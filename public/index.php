<?php

declare(strict_types=1);

require __DIR__ . '/../app/core/bootstrap.php';

$page = $_GET['page'] ?? (AuthService::check() ? 'dashboard' : 'about');
$allowedPages = [
    'about',
    'login',
    'register',
    'dashboard',
    'products',
    'quotes',
    'subscriptions',
    'payments',
    'claims',
    'reports',
    'users',
    'claim_rules',
    'audit_logs',
    'policy_document',
    'attestation',
    'claim_report',
    'policy_pdf',
    'attestation_pdf',
    'claim_pdf',
];

$publicPages = ['about', 'login', 'register'];
$pageRoles = [
    'dashboard' => ['admin', 'manager', 'client'],
    'products' => ['admin', 'manager', 'client'],
    'quotes' => ['admin', 'manager', 'client'],
    'subscriptions' => ['admin', 'manager'],
    'payments' => ['admin', 'manager'],
    'claims' => ['admin', 'manager', 'client'],
    'reports' => ['admin', 'manager'],
    'users' => ['admin'],
    'claim_rules' => ['admin'],
    'audit_logs' => ['admin'],
    'policy_document' => ['admin', 'manager', 'client'],
    'attestation' => ['admin', 'manager', 'client'],
    'claim_report' => ['admin', 'manager', 'client'],
    'policy_pdf' => ['admin', 'manager', 'client'],
    'attestation_pdf' => ['admin', 'manager', 'client'],
    'claim_pdf' => ['admin', 'manager', 'client'],
];

if (!in_array($page, $allowedPages, true)) {
    $page = AuthService::check() ? 'dashboard' : 'about';
}

try {
    if (!in_array($page, $publicPages, true)) {
        AuthService::requireLogin();
    }

    if (isset($pageRoles[$page])) {
        AuthService::requireRole($pageRoles[$page]);
    }

    if (in_array($page, ['login', 'register'], true) && AuthService::check()) {
        redirect('index.php?page=dashboard');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf($_POST['csrf_token'] ?? null);

        $action = $_POST['action'] ?? '';

        if ($action === 'login') {
            Validator::required($_POST, ['identifier', 'password']);
            $identifier = Validator::text((string) $_POST['identifier'], 'identifier', 3, 120);

            $loginStatus = AuthService::login($identifier, (string) $_POST['password']);
            if ($loginStatus === 'pending') {
                throw new ValidationException('Votre compte est en attente de validation par un administrateur.');
            }

            if ($loginStatus !== 'success') {
                throw new ValidationException('Identifiants invalides.');
            }

            flash('success', 'Connexion reussie.');
            redirect('index.php?page=dashboard');
        }

        if ($action === 'register_client') {
            Validator::required($_POST, ['username', 'full_name', 'email', 'password']);
            Validator::username((string) $_POST['username']);
            Validator::text((string) $_POST['full_name'], 'full_name', 2, 120);
            Validator::email((string) $_POST['email'], 'email');
            Validator::strongPassword((string) $_POST['password']);

            $userId = InsuranceService::registerPendingClient($_POST);
            AuditService::log('user.registration.requested', 'user', $userId, ['role' => 'client']);
            flash('success', 'Demande d\'inscription envoyee. Un admin doit valider votre compte avant connexion.');
            redirect('index.php?page=login');
        }

        if ($action === 'logout') {
            AuthService::logout();
            flash('success', 'Deconnexion effectuee.');
            redirect('index.php?page=login');
        }

        if ($action === 'create_quote') {
            AuthService::requireRole(['admin', 'manager', 'client']);
            $currentUser = current_user() ?? [];
            $_POST['customer_name'] = (string) ($currentUser['full_name'] ?? $_POST['customer_name'] ?? '');
            $_POST['customer_email'] = (string) ($currentUser['email'] ?? $_POST['customer_email'] ?? '');

            Validator::required($_POST, ['customer_name', 'customer_email', 'customer_phone', 'product_id', 'coverage_amount', 'frequency', 'risk_score', 'questionnaire']);
            Validator::text((string) $_POST['customer_name'], 'customer_name', 2, 120);
            Validator::email((string) $_POST['customer_email'], 'customer_email');
            Validator::text((string) $_POST['customer_phone'], 'customer_phone', 6, 40);
            Validator::integer((int) $_POST['product_id'], 'product_id', 1, 999999999);
            Validator::decimal((float) $_POST['coverage_amount'], 'coverage_amount', 10000, 10000000000);
            Validator::enum((string) $_POST['frequency'], 'frequency', ['monthly', 'quarterly', 'semiannual', 'annual']);
            Validator::integer((int) $_POST['risk_score'], 'risk_score', 0, 100);
            Validator::text((string) $_POST['questionnaire'], 'questionnaire', 5, 3000);

            $quoteId = InsuranceService::createQuote($_POST);
            AuditService::log('quote.created', 'quote', $quoteId, [
                'product_id' => (int) $_POST['product_id'],
                'coverage_amount' => (float) $_POST['coverage_amount'],
            ]);
            flash('success', 'Devis enregistre avec succes.');
            redirect('index.php?page=quotes');
        }

        if ($action === 'submit_quote') {
            AuthService::requireRole(['client']);
            Validator::required($_POST, ['quote_id']);
            Validator::integer((int) $_POST['quote_id'], 'quote_id', 1, 999999999);

            InsuranceService::submitQuote((int) $_POST['quote_id'], (int) AuthService::id());
            AuditService::log('quote.submitted', 'quote', (int) $_POST['quote_id'], []);
            flash('success', 'Devis soumis avec succes. Il est maintenant visible par le gestionnaire ou l\'admin.');
            redirect('index.php?page=quotes');
        }

        if ($action === 'subscribe') {
            AuthService::requireRole(['admin', 'manager']);
            Validator::required($_POST, ['quote_id', 'start_date', 'end_date', 'kyc_status', 'signature']);
            Validator::integer((int) $_POST['quote_id'], 'quote_id', 1, 999999999);
            Validator::date((string) $_POST['start_date'], 'start_date');
            Validator::date((string) $_POST['end_date'], 'end_date');
            Validator::enum((string) $_POST['kyc_status'], 'kyc_status', ['pending', 'validated', 'rejected']);
            Validator::text((string) $_POST['signature'], 'signature', 4, 255);

            if ((string) $_POST['start_date'] >= (string) $_POST['end_date']) {
                throw new ValidationException('La date de fin doit etre superieure a la date de debut.');
            }

            $contractId = InsuranceService::subscribeFromQuote((int) $_POST['quote_id'], $_POST);
            AuditService::log('contract.subscribed', 'contract', $contractId, [
                'quote_id' => (int) $_POST['quote_id'],
                'kyc_status' => (string) $_POST['kyc_status'],
            ]);
            flash('success', 'Souscription effectuee et police generee.');
            redirect('index.php?page=subscriptions');
        }

        if ($action === 'create_claim') {
            AuthService::requireRole(['admin', 'manager', 'client']);
            Validator::required($_POST, ['contract_id', 'incident_date', 'declaration_date', 'description', 'claimed_amount']);
            Validator::integer((int) $_POST['contract_id'], 'contract_id', 1, 999999999);
            Validator::date((string) $_POST['incident_date'], 'incident_date');
            Validator::date((string) $_POST['declaration_date'], 'declaration_date');
            Validator::text((string) $_POST['description'], 'description', 10, 5000);
            Validator::decimal((float) $_POST['claimed_amount'], 'claimed_amount', 0, 10000000000);

            if (AuthService::hasRole(['admin', 'manager'])) {
                Validator::required($_POST, ['manager_name', 'decision', 'franchise', 'plafond', 'vetuste_percent']);
                Validator::text((string) $_POST['manager_name'], 'manager_name', 2, 120);
                Validator::enum((string) $_POST['decision'], 'decision', ['accepted', 'partial', 'refused']);
                Validator::decimal((float) $_POST['franchise'], 'franchise', 0, 10000000000);
                Validator::decimal((float) $_POST['plafond'], 'plafond', 0, 10000000000);
                Validator::decimal((float) $_POST['vetuste_percent'], 'vetuste_percent', 0, 100);

                if ((string) $_POST['decision'] === 'refused') {
                    Validator::required($_POST, ['decision_message']);
                    Validator::text((string) $_POST['decision_message'], 'decision_message', 5, 500);
                }
            } else {
                $clientRules = InsuranceService::getClaimRulesForContract((int) $_POST['contract_id']);
                $_POST['manager_name'] = 'A affecter';
                $_POST['decision'] = 'partial';
                $_POST['decision_message'] = 'Sinistre en cours d\'analyse par le gestionnaire.';
                $_POST['franchise'] = (string) $clientRules['franchise'];
                $_POST['plafond'] = (string) $clientRules['plafond'];
                $_POST['vetuste_percent'] = (string) $clientRules['vetuste_percent'];
                $_POST['expertise_required'] = (int) $clientRules['expertise_required'];
                $_POST['expertise_order'] = '';
            }

            $attachmentPath = null;

            if (!empty($_FILES['attachment']['name'])) {
                if ((int) $_FILES['attachment']['size'] > 5 * 1024 * 1024) {
                    throw new ValidationException('La piece jointe depasse 5 Mo.');
                }

                $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
                $ext = strtolower(pathinfo((string) $_FILES['attachment']['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowedExtensions, true)) {
                    throw new ValidationException('Type de piece jointe non autorise.');
                }

                $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $_FILES['attachment']['name']);
                $target = UPLOAD_PATH . $safeName;

                if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target)) {
                    $attachmentPath = 'uploads/' . $safeName;
                }
            }

            $_POST['attachment_path'] = $attachmentPath;
            if (AuthService::hasRole(['admin', 'manager'])) {
                $_POST['expertise_required'] = isset($_POST['expertise_required']) ? 1 : 0;
            }

            $claimId = InsuranceService::createClaim($_POST);
            AuditService::log('claim.created', 'claim', $claimId, [
                'contract_id' => (int) $_POST['contract_id'],
                'decision' => (string) $_POST['decision'],
            ]);
            flash('success', 'Sinistre declare avec succes.');
            redirect('index.php?page=claims');
        }

        if ($action === 'review_claim') {
            AuthService::requireRole(['admin', 'manager']);
            Validator::required($_POST, ['claim_id', 'decision', 'manager_name']);
            Validator::integer((int) $_POST['claim_id'], 'claim_id', 1, 999999999);
            Validator::enum((string) $_POST['decision'], 'decision', ['accepted', 'partial', 'refused']);
            Validator::text((string) $_POST['manager_name'], 'manager_name', 2, 120);

            if ((string) $_POST['decision'] === 'refused') {
                Validator::required($_POST, ['decision_message']);
                Validator::text((string) $_POST['decision_message'], 'decision_message', 5, 500);
            }

            InsuranceService::reviewClaimDecision(
                (int) $_POST['claim_id'],
                (string) $_POST['decision'],
                (string) $_POST['manager_name'],
                trim((string) ($_POST['decision_message'] ?? ''))
            );

            AuditService::log('claim.reviewed', 'claim', (int) $_POST['claim_id'], [
                'decision' => (string) $_POST['decision'],
                'manager_name' => (string) $_POST['manager_name'],
                'decision_message' => trim((string) ($_POST['decision_message'] ?? '')),
            ]);

            flash('success', 'Decision de sinistre mise a jour.');
            redirect('index.php?page=claims');
        }

        if ($action === 'mark_contribution_paid') {
            AuthService::requireRole(['admin', 'manager']);
            Validator::required($_POST, ['contribution_id']);
            Validator::integer((int) $_POST['contribution_id'], 'contribution_id', 1, 999999999);

            Database::query('UPDATE contributions SET status = :status, paid_at = NOW(), updated_by_user_id = :updated_by_user_id WHERE id = :id', [
                'status' => 'paid',
                'updated_by_user_id' => AuthService::id(),
                'id' => (int) $_POST['contribution_id'],
            ]);
            AuditService::log('contribution.marked_paid', 'contribution', (int) $_POST['contribution_id'], []);
            flash('success', 'Cotisation marquee comme payee.');
            redirect('index.php?page=payments');
        }

        if ($action === 'create_user') {
            AuthService::requireRole(['admin']);
            Validator::required($_POST, ['username', 'full_name', 'email', 'password', 'role']);
            Validator::username((string) $_POST['username']);
            Validator::text((string) $_POST['full_name'], 'full_name', 2, 120);
            Validator::email((string) $_POST['email'], 'email');
            Validator::strongPassword((string) $_POST['password']);
            Validator::enum((string) $_POST['role'], 'role', ['client', 'manager', 'admin']);

            $userId = InsuranceService::createUser($_POST);
            AuditService::log('user.created', 'user', $userId, ['role' => (string) $_POST['role']]);
            flash('success', 'Utilisateur cree avec succes.');
            redirect('index.php?page=users');
        }

        if ($action === 'approve_user') {
            AuthService::requireRole(['admin']);
            Validator::required($_POST, ['user_id']);
            Validator::integer((int) $_POST['user_id'], 'user_id', 1, 999999999);

            InsuranceService::activateUser((int) $_POST['user_id']);
            AuditService::log('user.activated', 'user', (int) $_POST['user_id'], []);
            flash('success', 'Utilisateur valide avec succes.');
            redirect('index.php?page=users');
        }

        if ($action === 'delete_user') {
            AuthService::requireRole(['admin']);
            Validator::required($_POST, ['user_id']);
            Validator::integer((int) $_POST['user_id'], 'user_id', 1, 999999999);

            InsuranceService::deleteUser((int) $_POST['user_id'], (int) AuthService::id());
            AuditService::log('user.deleted', 'user', (int) $_POST['user_id'], []);
            flash('success', 'Utilisateur supprime avec succes.');
            redirect('index.php?page=users');
        }

        if ($action === 'update_claim_rule') {
            AuthService::requireRole(['admin']);
            Validator::required($_POST, ['rule_id', 'franchise', 'plafond', 'vetuste_percent', 'expertise_required']);
            Validator::integer((int) $_POST['rule_id'], 'rule_id', 1, 999999999);
            Validator::decimal((float) $_POST['franchise'], 'franchise', 0, 10000000000);
            Validator::decimal((float) $_POST['plafond'], 'plafond', 0, 10000000000);
            Validator::decimal((float) $_POST['vetuste_percent'], 'vetuste_percent', 0, 100);
            Validator::enum((string) $_POST['expertise_required'], 'expertise_required', ['0', '1']);

            InsuranceService::updateClaimRule($_POST);
            AuditService::log('claim_rule.updated', 'claim_rule', (int) $_POST['rule_id'], [
                'franchise' => (float) $_POST['franchise'],
                'plafond' => (float) $_POST['plafond'],
                'vetuste_percent' => (float) $_POST['vetuste_percent'],
                'expertise_required' => (int) $_POST['expertise_required'],
            ]);

            flash('success', 'Regle sinistre mise a jour.');
            redirect('index.php?page=claim_rules');
        }
    }

    $products = [];
    $stats = ['contracts' => 0, 'premiums' => 0, 'claims' => 0, 'indemnities' => 0];
    $quotes = [];
    $contracts = [];
    $claims = [];
    $contributions = [];
    $report = [];
    $users = [];
    $claimRules = [];
    $auditLogs = [];
    $selectedContract = null;
    $selectedClaim = null;

    if (AuthService::check()) {
        $products = InsuranceService::listProducts();
        $stats = InsuranceService::getDashboardStats();
        $quotes = AuthService::hasRole(['client'])
            ? InsuranceService::listQuotes(AuthService::id())
            : InsuranceService::listQuotes(null, ['submitted', 'approved', 'expired']);
        $contracts = InsuranceService::listContracts();
        $claims = InsuranceService::listClaims();
        $contributions = InsuranceService::listContributions();
        $report = InsuranceService::getSinistralityReport();
    }

    if ($page === 'users') {
        $users = InsuranceService::listUsers();
    }

    if ($page === 'claim_rules') {
        $claimRules = InsuranceService::listClaimRules();
    }

    if ($page === 'audit_logs') {
        $auditLogs = AuditService::listLatest(300);
    }

    if (($page === 'policy_document' || $page === 'attestation' || $page === 'policy_pdf' || $page === 'attestation_pdf') && isset($_GET['id'])) {
        $selectedContract = Database::query(
            'SELECT c.*, q.customer_name, q.customer_email, p.name AS product_name
             FROM contracts c
             INNER JOIN quotes q ON q.id = c.quote_id
             INNER JOIN products p ON p.id = q.product_id
             WHERE c.id = :id',
            ['id' => (int) $_GET['id']]
        )->fetch();
    }

    if (($page === 'claim_report' || $page === 'claim_pdf') && isset($_GET['id'])) {
        $selectedClaim = Database::query(
            'SELECT cl.*, ct.policy_number
             FROM claims cl
             INNER JOIN contracts ct ON ct.id = cl.contract_id
             WHERE cl.id = :id',
            ['id' => (int) $_GET['id']]
        )->fetch();
    }

    if ($page === 'policy_pdf') {
        if (!$selectedContract) {
            throw new RuntimeException('Police introuvable.');
        }

        AuditService::log('document.policy_pdf.download', 'contract', (int) $selectedContract['id'], []);
        PdfService::streamPolicy($selectedContract);
    }

    if ($page === 'attestation_pdf') {
        if (!$selectedContract) {
            throw new RuntimeException('Attestation introuvable.');
        }

        AuditService::log('document.attestation_pdf.download', 'contract', (int) $selectedContract['id'], []);
        PdfService::streamAttestation($selectedContract);
    }

    if ($page === 'claim_pdf') {
        if (!$selectedClaim) {
            throw new RuntimeException('Rapport de sinistre introuvable.');
        }

        AuditService::log('document.claim_pdf.download', 'claim', (int) $selectedClaim['id'], []);
        PdfService::streamClaimReport($selectedClaim);
    }

    render($page, [
        'products' => $products,
        'stats' => $stats,
        'quotes' => $quotes,
        'contracts' => $contracts,
        'claims' => $claims,
        'contributions' => $contributions,
        'report' => $report,
        'users' => $users,
        'claimRules' => $claimRules,
        'auditLogs' => $auditLogs,
        'selectedContract' => $selectedContract,
        'selectedClaim' => $selectedClaim,
        'activePage' => $page,
    ]);
} catch (ValidationException $exception) {
    flash('error', $exception->getMessage());
    redirect('index.php?page=' . urlencode($page));
} catch (Throwable $exception) {
    http_response_code(500);
    echo '<h1>Erreur applicative</h1>';
    echo '<p>' . e($exception->getMessage()) . '</p>';
}
