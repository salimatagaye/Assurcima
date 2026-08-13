<?php

declare(strict_types=1);

final class InsuranceService
{
    public static function getClaimRulesForContract(int $contractId): array
    {
        $row = Database::query(
            'SELECT cr.franchise, cr.plafond, cr.vetuste_percent, cr.expertise_required
             FROM contracts c
             INNER JOIN quotes q ON q.id = c.quote_id
             INNER JOIN claim_rules cr ON cr.product_id = q.product_id
             WHERE c.id = :id',
            ['id' => $contractId]
        )->fetch();

        if (!$row) {
            throw new RuntimeException('Contrat introuvable pour regles sinistre.');
        }

        return [
            'franchise' => (float) $row['franchise'],
            'plafond' => (float) $row['plafond'],
            'vetuste_percent' => (float) $row['vetuste_percent'],
            'expertise_required' => (int) $row['expertise_required'],
        ];
    }

    public static function listClaimRules(): array
    {
        return Database::query(
            'SELECT cr.id, cr.product_id, p.code AS product_code, p.name AS product_name,
                    cr.franchise, cr.plafond, cr.vetuste_percent, cr.expertise_required, cr.updated_at
             FROM claim_rules cr
             INNER JOIN products p ON p.id = cr.product_id
             ORDER BY p.name ASC'
        )->fetchAll();
    }

    public static function updateClaimRule(array $payload): void
    {
        Database::query(
            'UPDATE claim_rules
             SET franchise = :franchise,
                 plafond = :plafond,
                 vetuste_percent = :vetuste_percent,
                 expertise_required = :expertise_required,
                 updated_at = NOW()
             WHERE id = :id',
            [
                'id' => (int) $payload['rule_id'],
                'franchise' => (float) $payload['franchise'],
                'plafond' => (float) $payload['plafond'],
                'vetuste_percent' => (float) $payload['vetuste_percent'],
                'expertise_required' => (int) $payload['expertise_required'],
            ]
        );
    }

    public static function listUsers(): array
    {
        return Database::query('SELECT id, username, full_name, email, role, is_active, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public static function createUser(array $payload): int
    {
        self::ensureUsernameAvailable((string) $payload['username']);
        self::ensureEmailAvailable((string) $payload['email']);

        Database::query(
            'INSERT INTO users (username, full_name, email, password_hash, role, is_active)
             VALUES (:username, :full_name, :email, :password_hash, :role, :is_active)',
            [
                'username' => strtolower(trim((string) $payload['username'])),
                'full_name' => trim($payload['full_name']),
                'email' => strtolower(trim($payload['email'])),
                'password_hash' => password_hash($payload['password'], PASSWORD_DEFAULT),
                'role' => $payload['role'],
                'is_active' => 1,
            ]
        );

        return (int) Database::connection()->lastInsertId();
    }

    public static function registerPendingClient(array $payload): int
    {
        self::ensureUsernameAvailable((string) $payload['username']);
        self::ensureEmailAvailable((string) $payload['email']);

        $username = strtolower(trim((string) $payload['username']));
        Database::query(
            'INSERT INTO users (username, full_name, email, password_hash, role, is_active)
             VALUES (:username, :full_name, :email, :password_hash, :role, :is_active)',
            [
                'username' => $username,
                'full_name' => trim((string) $payload['full_name']),
                'email' => strtolower(trim((string) $payload['email'])),
                'password_hash' => password_hash($payload['password'], PASSWORD_DEFAULT),
                'role' => 'client',
                'is_active' => 0,
            ]
        );

        return (int) Database::connection()->lastInsertId();
    }

    public static function activateUser(int $userId): void
    {
        $user = Database::query('SELECT id, is_active FROM users WHERE id = :id', ['id' => $userId])->fetch();
        if (!$user) {
            throw new ValidationException('Utilisateur introuvable.');
        }

        if ((int) $user['is_active'] === 1) {
            throw new ValidationException('Cet utilisateur est deja actif.');
        }

        Database::query('UPDATE users SET is_active = 1 WHERE id = :id', ['id' => $userId]);
    }

    public static function deleteUser(int $userId, int $actorUserId): void
    {
        if ($userId === $actorUserId) {
            throw new ValidationException('Suppression de votre propre compte interdite.');
        }

        $user = Database::query('SELECT id, role FROM users WHERE id = :id', ['id' => $userId])->fetch();
        if (!$user) {
            throw new ValidationException('Utilisateur introuvable.');
        }

        if ((string) $user['role'] === 'admin') {
            $adminCount = (int) Database::query('SELECT COUNT(*) AS total FROM users WHERE role = :role AND is_active = 1', ['role' => 'admin'])->fetch()['total'];
            if ($adminCount <= 1) {
                throw new ValidationException('Impossible de supprimer le dernier admin actif.');
            }
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            // Keep business history while allowing account deletion.
            Database::query('UPDATE quotes SET created_by_user_id = NULL WHERE created_by_user_id = :id', ['id' => $userId]);
            Database::query('UPDATE contracts SET created_by_user_id = NULL WHERE created_by_user_id = :id', ['id' => $userId]);
            Database::query('UPDATE claims SET created_by_user_id = NULL WHERE created_by_user_id = :id', ['id' => $userId]);
            Database::query('UPDATE contributions SET updated_by_user_id = NULL WHERE updated_by_user_id = :id', ['id' => $userId]);
            Database::query('UPDATE audit_logs SET user_id = NULL WHERE user_id = :id', ['id' => $userId]);

            Database::query('DELETE FROM users WHERE id = :id', ['id' => $userId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    private static function ensureUsernameAvailable(string $username): void
    {
        $cleanUsername = strtolower(trim($username));
        $existingUser = Database::query('SELECT id FROM users WHERE username = :username', ['username' => $cleanUsername])->fetch();
        if ($existingUser) {
            throw new ValidationException('Ce nom d\'utilisateur est deja utilise.');
        }
    }

    private static function ensureEmailAvailable(string $email): void
    {
        $cleanEmail = strtolower(trim($email));
        $existingUser = Database::query('SELECT id FROM users WHERE email = :email', ['email' => $cleanEmail])->fetch();
        if ($existingUser) {
            throw new ValidationException('Cet email est deja utilise.');
        }
    }

    public static function listProducts(): array
    {
        return Database::query('SELECT * FROM products ORDER BY name ASC')->fetchAll();
    }

    public static function getDashboardStats(): array
    {
        $contracts = (int) Database::query('SELECT COUNT(*) AS total FROM contracts')->fetch()['total'];
        $premiums = (float) Database::query("SELECT COALESCE(SUM(amount), 0) AS total FROM contributions WHERE status IN ('paid', 'scheduled')")->fetch()['total'];
        $claims = (int) Database::query('SELECT COUNT(*) AS total FROM claims')->fetch()['total'];
        $indemnities = (float) Database::query("SELECT COALESCE(SUM(approved_amount), 0) AS total FROM claims WHERE decision IN ('accepted', 'partial')")->fetch()['total'];

        return [
            'contracts' => $contracts,
            'premiums' => $premiums,
            'claims' => $claims,
            'indemnities' => $indemnities,
        ];
    }

    public static function calculatePremium(int $productId, int $riskScore, float $coverageAmount, string $frequency): float
    {
        $product = Database::query('SELECT base_rate, min_premium FROM products WHERE id = :id', ['id' => $productId])->fetch();

        if (!$product) {
            throw new RuntimeException('Produit introuvable.');
        }

        $frequencyFactor = match ($frequency) {
            'monthly' => 1.05,
            'quarterly' => 1.03,
            'semiannual' => 1.02,
            default => 1.00,
        };

        $riskFactor = 1 + ($riskScore / 100);
        $gross = ($coverageAmount * ((float) $product['base_rate'] / 100)) * $riskFactor * $frequencyFactor;

        return max((float) $product['min_premium'], round($gross, 2));
    }

    public static function createQuote(array $payload): int
    {
        $isClient = AuthService::hasRole(['client']);
        $premium = self::calculatePremium(
            (int) $payload['product_id'],
            (int) $payload['risk_score'],
            (float) $payload['coverage_amount'],
            $payload['frequency']
        );

        Database::query(
            'INSERT INTO quotes (customer_name, customer_email, customer_phone, product_id, profile_data, coverage_amount, frequency, premium_estimate, status, created_by_user_id)
             VALUES (:customer_name, :customer_email, :customer_phone, :product_id, :profile_data, :coverage_amount, :frequency, :premium_estimate, :status, :created_by_user_id)',
            [
                'customer_name' => trim($payload['customer_name']),
                'customer_email' => trim($payload['customer_email']),
                'customer_phone' => trim($payload['customer_phone']),
                'product_id' => (int) $payload['product_id'],
                'profile_data' => json_encode([
                    'risk_score' => (int) $payload['risk_score'],
                    'questionnaire' => trim($payload['questionnaire']),
                ], JSON_THROW_ON_ERROR),
                'coverage_amount' => (float) $payload['coverage_amount'],
                'frequency' => $payload['frequency'],
                'premium_estimate' => $premium,
                'status' => $isClient ? 'draft' : 'submitted',
                'created_by_user_id' => AuthService::id(),
            ]
        );

        return (int) Database::connection()->lastInsertId();
    }

    public static function listQuotes(?int $userId = null, ?array $statuses = null): array
    {
        $sql =
            'SELECT q.*, p.name AS product_name
             FROM quotes q
             INNER JOIN products p ON p.id = q.product_id';
        $params = [];
        $conditions = [];

        if ($userId !== null) {
            $conditions[] = 'q.created_by_user_id = :user_id';
            $params['user_id'] = $userId;
        }

        if ($statuses !== null && $statuses !== []) {
            $placeholders = [];
            foreach (array_values($statuses) as $index => $status) {
                $placeholder = 'status_' . $index;
                $placeholders[] = ':' . $placeholder;
                $params[$placeholder] = $status;
            }

            $conditions[] = 'q.status IN (' . implode(', ', $placeholders) . ')';
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY q.created_at DESC';

        return Database::query($sql, $params)->fetchAll();
    }

    public static function submitQuote(int $quoteId, int $userId): void
    {
        $quote = Database::query('SELECT id, created_by_user_id, status FROM quotes WHERE id = :id', ['id' => $quoteId])->fetch();

        if (!$quote) {
            throw new RuntimeException('Devis introuvable.');
        }

        if ((int) $quote['created_by_user_id'] !== $userId) {
            throw new ValidationException('Vous ne pouvez soumettre que vos propres devis.');
        }

        if ((string) $quote['status'] !== 'draft') {
            throw new ValidationException('Seul un devis en brouillon peut etre soumis.');
        }

        Database::query('UPDATE quotes SET status = :status WHERE id = :id', [
            'status' => 'submitted',
            'id' => $quoteId,
        ]);
    }

    public static function subscribeFromQuote(int $quoteId, array $payload): int
    {
        $quote = Database::query('SELECT * FROM quotes WHERE id = :id', ['id' => $quoteId])->fetch();

        if (!$quote) {
            throw new RuntimeException('Devis introuvable.');
        }

        Database::query(
            'INSERT INTO contracts (quote_id, policy_number, start_date, end_date, periodicity, premium_amount, kyc_status, e_signature_hash, status, created_by_user_id)
             VALUES (:quote_id, :policy_number, :start_date, :end_date, :periodicity, :premium_amount, :kyc_status, :e_signature_hash, :status, :created_by_user_id)',
            [
                'quote_id' => $quoteId,
                'policy_number' => self::generatePolicyNumber(),
                'start_date' => $payload['start_date'],
                'end_date' => $payload['end_date'],
                'periodicity' => $quote['frequency'],
                'premium_amount' => (float) $quote['premium_estimate'],
                'kyc_status' => $payload['kyc_status'],
                'e_signature_hash' => hash('sha256', $payload['signature'] . '|' . microtime(true)),
                'status' => 'active',
                'created_by_user_id' => AuthService::id(),
            ]
        );

        $contractId = (int) Database::connection()->lastInsertId();

        Database::query('UPDATE quotes SET status = :status WHERE id = :id', [
            'status' => 'approved',
            'id' => $quoteId,
        ]);

        self::scheduleContributions($contractId);

        return $contractId;
    }

    public static function listContracts(): array
    {
        return Database::query(
            'SELECT c.*, q.customer_name, q.customer_email, p.name AS product_name
             FROM contracts c
             INNER JOIN quotes q ON q.id = c.quote_id
             INNER JOIN products p ON p.id = q.product_id
             ORDER BY c.created_at DESC'
        )->fetchAll();
    }

    public static function scheduleContributions(int $contractId): void
    {
        $contract = Database::query('SELECT * FROM contracts WHERE id = :id', ['id' => $contractId])->fetch();

        if (!$contract) {
            throw new RuntimeException('Contrat introuvable.');
        }

        $periodicity = $contract['periodicity'];
        $monthsStep = match ($periodicity) {
            'monthly' => 1,
            'quarterly' => 3,
            'semiannual' => 6,
            default => 12,
        };

        $start = new DateTimeImmutable($contract['start_date']);
        $end = new DateTimeImmutable($contract['end_date']);
        $current = $start;

        while ($current <= $end) {
            Database::query(
                'INSERT INTO contributions (contract_id, due_date, amount, status, auto_debit)
                 VALUES (:contract_id, :due_date, :amount, :status, :auto_debit)',
                [
                    'contract_id' => $contractId,
                    'due_date' => $current->format('Y-m-d'),
                    'amount' => (float) $contract['premium_amount'],
                    'status' => 'scheduled',
                    'auto_debit' => 1,
                ]
            );

            $current = $current->modify('+' . $monthsStep . ' months');
        }
    }

    public static function listContributions(): array
    {
        return Database::query(
            'SELECT ct.policy_number, co.*
             FROM contributions co
             INNER JOIN contracts ct ON ct.id = co.contract_id
             ORDER BY co.due_date DESC'
        )->fetchAll();
    }

    public static function createClaim(array $payload): int
    {
        $coverageInfo = [
            'franchise' => (float) $payload['franchise'],
            'plafond' => (float) $payload['plafond'],
            'vetuste_percent' => (float) $payload['vetuste_percent'],
        ];

        $decision = (string) $payload['decision'];
        $isRefused = $decision === 'refused';

        Database::query(
            'INSERT INTO claims (contract_id, manager_name, incident_date, declaration_date, description, attachment_path, expertise_required, expertise_order, claimed_amount, coverage_data, approved_amount, decision, decision_message, claim_case_status, closed_at, created_by_user_id)
             VALUES (:contract_id, :manager_name, :incident_date, :declaration_date, :description, :attachment_path, :expertise_required, :expertise_order, :claimed_amount, :coverage_data, :approved_amount, :decision, :decision_message, :claim_case_status, :closed_at, :created_by_user_id)',
            [
                'contract_id' => (int) $payload['contract_id'],
                'manager_name' => trim($payload['manager_name']),
                'incident_date' => $payload['incident_date'],
                'declaration_date' => $payload['declaration_date'],
                'description' => trim($payload['description']),
                'attachment_path' => $payload['attachment_path'],
                'expertise_required' => (int) $payload['expertise_required'],
                'expertise_order' => trim($payload['expertise_order']),
                'claimed_amount' => (float) $payload['claimed_amount'],
                'coverage_data' => json_encode($coverageInfo, JSON_THROW_ON_ERROR),
                'approved_amount' => $isRefused
                    ? 0
                    : self::estimateIndemnity(
                        (float) $payload['claimed_amount'],
                        (float) $payload['franchise'],
                        (float) $payload['plafond'],
                        (float) $payload['vetuste_percent']
                    ),
                'decision' => $decision,
                'decision_message' => trim((string) ($payload['decision_message'] ?? '')),
                'claim_case_status' => $isRefused ? 'closed' : 'open',
                'closed_at' => $isRefused ? date('Y-m-d H:i:s') : null,
                'created_by_user_id' => AuthService::id(),
            ]
        );

        return (int) Database::connection()->lastInsertId();
    }

    public static function reviewClaimDecision(int $claimId, string $decision, string $managerName, string $decisionMessage): void
    {
        $claim = Database::query('SELECT * FROM claims WHERE id = :id', ['id' => $claimId])->fetch();

        if (!$claim) {
            throw new RuntimeException('Sinistre introuvable.');
        }

        if (($claim['claim_case_status'] ?? 'open') === 'closed') {
            throw new RuntimeException('Dossier deja classe. La decision ne peut plus etre modifiee.');
        }

        $coverageData = json_decode((string) $claim['coverage_data'], true);
        $franchise = (float) ($coverageData['franchise'] ?? 0);
        $plafond = (float) ($coverageData['plafond'] ?? 0);
        $vetuste = (float) ($coverageData['vetuste_percent'] ?? 0);

        $approvedAmount = 0.0;
        if ($decision !== 'refused') {
            $approvedAmount = self::estimateIndemnity(
                (float) $claim['claimed_amount'],
                $franchise,
                $plafond,
                $vetuste
            );
        }

        Database::query(
            'UPDATE claims
             SET decision = :decision,
                 manager_name = :manager_name,
                 approved_amount = :approved_amount,
                 settlement_order_status = :settlement_order_status,
                 decision_message = :decision_message,
                 claim_case_status = :claim_case_status,
                 closed_at = :closed_at
             WHERE id = :id',
            [
                'decision' => $decision,
                'manager_name' => trim($managerName),
                'approved_amount' => $approvedAmount,
                'settlement_order_status' => $decision === 'refused' ? 'pending' : 'issued',
                'decision_message' => trim($decisionMessage),
                'claim_case_status' => $decision === 'refused' ? 'closed' : 'open',
                'closed_at' => $decision === 'refused' ? date('Y-m-d H:i:s') : null,
                'id' => $claimId,
            ]
        );
    }

    public static function listClaims(): array
    {
        return Database::query(
            'SELECT cl.*, ct.policy_number
             FROM claims cl
             INNER JOIN contracts ct ON ct.id = cl.contract_id
             ORDER BY cl.created_at DESC'
        )->fetchAll();
    }

    public static function estimateIndemnity(float $claimed, float $franchise, float $plafond, float $vetustePercent): float
    {
        $afterVetuste = $claimed * max(0, (100 - $vetustePercent)) / 100;
        $afterFranchise = max(0, $afterVetuste - $franchise);

        return round(min($afterFranchise, $plafond), 2);
    }

    public static function getSinistralityReport(): array
    {
        $rows = Database::query(
            'SELECT p.name AS product_name,
                    COALESCE(SUM(c.premium_amount), 0) AS total_cotisations,
                    COALESCE(SUM(CASE WHEN cl.decision IN ("accepted", "partial") THEN cl.approved_amount ELSE 0 END), 0) AS total_sinistres
             FROM products p
             LEFT JOIN quotes q ON q.product_id = p.id
             LEFT JOIN contracts c ON c.quote_id = q.id
             LEFT JOIN claims cl ON cl.contract_id = c.id
             GROUP BY p.id, p.name
             ORDER BY p.name ASC'
        )->fetchAll();

        foreach ($rows as &$row) {
            $cotisations = (float) $row['total_cotisations'];
            $sinistres = (float) $row['total_sinistres'];
            $row['ratio_sp'] = $cotisations > 0 ? round(($sinistres / $cotisations) * 100, 2) : 0.0;
        }

        return $rows;
    }

    public static function generatePolicyNumber(): string
    {
        return 'POL-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
