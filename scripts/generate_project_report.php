<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$generatedAt = date('Y-m-d H:i');
$outputDir = __DIR__ . '/../reports';
$outputFile = $outputDir . '/rapport-projet-assurcima.pdf';

if (!is_dir($outputDir) && !mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
    throw new RuntimeException('Impossible de creer le dossier reports.');
}

$html = '<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 26px 30px 34px 30px; }
        body { font-family: DejaVu Sans, sans-serif; color: #162531; font-size: 11px; line-height: 1.45; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 24px; color: #0f766e; margin-bottom: 8px; }
        h2 { font-size: 16px; color: #0f172a; margin: 20px 0 8px; padding-bottom: 4px; border-bottom: 2px solid #d8e4e8; }
        h3 { font-size: 12px; color: #0f172a; margin: 0 0 6px; }
        p { margin: 0 0 8px; }
        .muted { color: #5c6b73; }
        .hero { background: #eef7f7; border: 1px solid #c9e2e0; border-radius: 10px; padding: 14px 16px; margin-bottom: 16px; }
        .two-col { width: 100%; border-collapse: separate; border-spacing: 10px 0; }
        .two-col td { width: 50%; vertical-align: top; }
        .card { border: 1px solid #dce3de; border-radius: 10px; padding: 10px; background: #ffffff; }
        .pill { display: inline-block; background: #d97706; color: #ffffff; border-radius: 999px; padding: 2px 8px; font-size: 10px; margin-right: 6px; }
        ul { margin: 6px 0 10px 18px; padding: 0; }
        li { margin-bottom: 4px; }
        .schema-table { width: 100%; border-collapse: separate; border-spacing: 8px; margin-top: 8px; }
        .schema-cell { border: 1px solid #b9c8cf; border-radius: 10px; background: #f8fbfc; padding: 10px; text-align: center; }
        .schema-arrow { text-align: center; color: #0f766e; font-weight: bold; font-size: 12px; }
        .term-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .term-table th, .term-table td { border: 1px solid #d7e1e4; padding: 7px; vertical-align: top; }
        .term-table th { background: #f1f7f8; text-align: left; }
        .kpi-table { width: 100%; border-collapse: separate; border-spacing: 8px; margin: 8px 0 0; }
        .kpi-table td { border: 1px solid #d7e1e4; border-radius: 10px; padding: 10px; background: #fbfcfd; vertical-align: top; }
        .footer-note { margin-top: 16px; padding-top: 8px; border-top: 1px solid #dce3de; font-size: 10px; color: #5c6b73; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="hero">
        <h1>' . esc(APP_NAME) . '</h1>
        <p><strong>Rapport de presentation du projet</strong></p>
        <p class="muted">Genere le ' . esc($generatedAt) . ' pour presenter les objectifs, l architecture, les modules fonctionnels et les flux metier.</p>
    </div>

    <h2>1. Resume executif</h2>
    <p>AssurCIMA Platform est une application web PHP/MySQL de gestion du cycle assurance CIMA. Elle couvre le parcours de bout en bout : information publique, inscription client, authentification par roles, devis, souscription, cotisations, declaration de sinistre, decision de gestion et edition PDF.</p>
    <p>Le projet vise un usage operationnel simple sur un environnement Apache/PHP, avec des controles metier cote serveur, une piste d audit et une base de donnees relationnelle structuree.</p>

    <table class="kpi-table">
        <tr>
            <td><span class="pill">Stack</span><strong>PHP 8 + MySQL + Apache</strong><br>Application server-rendered avec routeur central.</td>
            <td><span class="pill">PDF</span><strong>Dompdf</strong><br>Edition de police, attestation, rapport sinistre et documents projet.</td>
            <td><span class="pill">Securite</span><strong>CSRF + roles + audit</strong><br>Controles serveur et journalisation des actions sensibles.</td>
        </tr>
    </table>

    <h2>2. Objectifs fonctionnels</h2>
    <table class="two-col">
        <tr>
            <td>
                <div class="card">
                    <h3>Objectifs metier</h3>
                    <ul>
                        <li>Centraliser la gestion des produits d assurance.</li>
                        <li>Automatiser le calcul de cotisation et la souscription.</li>
                        <li>Suivre les cotisations et l encaissement theorique.</li>
                        <li>Ger er les sinistres avec regles configurables par produit.</li>
                        <li>Produire des documents PDF exploitables.</li>
                    </ul>
                </div>
            </td>
            <td>
                <div class="card">
                    <h3>Objectifs techniques</h3>
                    <ul>
                        <li>Proposer une base simple a deployer sur XAMPP ou EC2.</li>
                        <li>Maintenir une logique metier concentree dans des services PHP.</li>
                        <li>Securiser les operations sensibles cote serveur.</li>
                        <li>Conserver la tracabilite via un audit exploitable.</li>
                        <li>Permettre des evolutions incrementales par scripts SQL.</li>
                    </ul>
                </div>
            </td>
        </tr>
    </table>

    <h2>3. Architecture generale</h2>
    <p>L application suit une architecture web monolithique legere : un point d entree HTTP central, des services metier PHP, une base MySQL et un moteur PDF.</p>

    <table class="schema-table">
        <tr>
            <td class="schema-cell"><strong>Utilisateur</strong><br>Client, gestionnaire, admin</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell"><strong>Apache / public/index.php</strong><br>Routeur principal et controle des acces</td>
        </tr>
        <tr>
            <td class="schema-cell"><strong>Vues PHP</strong><br>Pages, formulaires, tableaux</td>
            <td class="schema-arrow">&lt;--&gt;</td>
            <td class="schema-cell"><strong>Services metier</strong><br>AuthService, InsuranceService, AuditService, PdfService</td>
        </tr>
        <tr>
            <td class="schema-cell"><strong>Base MySQL</strong><br>Users, quotes, contracts, claims, audit_logs</td>
            <td class="schema-arrow">&lt;--&gt;</td>
            <td class="schema-cell"><strong>Dompdf</strong><br>Generation de documents PDF</td>
        </tr>
    </table>

    <h2>4. Modules fonctionnels</h2>
    <table class="term-table">
        <tr>
            <th>Module</th>
            <th>Role dans le projet</th>
        </tr>
        <tr>
            <td>Accueil / A propos</td>
            <td>Expose les notions d assurance et le fonctionnement general avant authentification.</td>
        </tr>
        <tr>
            <td>Inscription / authentification</td>
            <td>Permet l inscription client en attente, puis la validation admin avant connexion.</td>
        </tr>
        <tr>
            <td>Produits et devis</td>
            <td>Catalogue des produits, collecte du profil de risque et calcul de cotisation.</td>
        </tr>
        <tr>
            <td>Souscription</td>
            <td>Transformation d un devis en contrat, generation du numero de police et de l echeancier.</td>
        </tr>
        <tr>
            <td>Cotisations</td>
            <td>Suivi des montants planifies, des echeances et du statut de paiement.</td>
        </tr>
        <tr>
            <td>Sinistres</td>
            <td>Declaration, analyse, application des regles, decision et cloture le cas echeant.</td>
        </tr>
        <tr>
            <td>Statistiques</td>
            <td>Mesure des cotisations, sinistres, indemnisations et ratio sinistres/cotisations.</td>
        </tr>
        <tr>
            <td>Administration</td>
            <td>Gestion des utilisateurs, regles sinistres et lecture des journaux d audit.</td>
        </tr>
    </table>

    <div class="page-break"></div>

    <h2>5. Flux metier principaux</h2>
    <h3>5.1 Parcours client et contrat</h3>
    <table class="schema-table">
        <tr>
            <td class="schema-cell">1. Lecture de la page A propos</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">2. Demande d inscription client</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">3. Validation par admin</td>
        </tr>
        <tr>
            <td class="schema-cell">4. Connexion</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">5. Creation du devis</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">6. Souscription du contrat</td>
        </tr>
        <tr>
            <td class="schema-cell">7. Generation des cotisations</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">8. Paiement / suivi</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">9. Edition police / attestation PDF</td>
        </tr>
    </table>

    <h3>5.2 Parcours sinistre</h3>
    <table class="schema-table">
        <tr>
            <td class="schema-cell">Declaration du sinistre</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">Application des regles produit<br>franchise, plafond, vetuste</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">Decision gestionnaire<br>accepted / partial / refused</td>
        </tr>
        <tr>
            <td class="schema-cell">Calcul indemnisation</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">Emission ordre de reglement</td>
            <td class="schema-arrow">--&gt;</td>
            <td class="schema-cell">Cloture automatique si refus</td>
        </tr>
    </table>

    <h2>6. Termes d assurance expliques</h2>
    <table class="term-table">
        <tr>
            <th>Terme</th>
            <th>Definition resumee</th>
            <th>Impact dans l application</th>
        </tr>
        <tr>
            <td>Franchise</td>
            <td>Part du dommage restant a la charge de l assure.</td>
            <td>Deduite du montant reclame avant calcul du montant approuve.</td>
        </tr>
        <tr>
            <td>Vetuste</td>
            <td>Depreciation d un bien en fonction du temps.</td>
            <td>Reduit le montant indemnisable selon un pourcentage parametre.</td>
        </tr>
        <tr>
            <td>Plafond</td>
            <td>Montant maximal pris en charge.</td>
            <td>Limite superieure du calcul d indemnisation.</td>
        </tr>
        <tr>
            <td>Cotisation</td>
            <td>Montant theorique paye pour etre couvert.</td>
            <td>Calculee a partir du produit, du capital et du score de risque.</td>
        </tr>
        <tr>
            <td>KYC</td>
            <td>Verification du dossier client avant validation.</td>
            <td>Stocke dans le contrat avec statut pending, validated ou rejected.</td>
        </tr>
    </table>

    <h2>7. Donnees et structure</h2>
    <p>Le schema relationnel principal repose sur les tables suivantes :</p>
    <ul>
        <li><strong>users</strong> : identite, role, statut actif, authentification.</li>
        <li><strong>products</strong> et <strong>claim_rules</strong> : catalogue et parametres d indemnisation.</li>
        <li><strong>quotes</strong> : demandes de devis et estimation de cotisation.</li>
        <li><strong>contracts</strong> : police, couverture, KYC, periodicite, statut.</li>
        <li><strong>contributions</strong> : echeances et paiements.</li>
        <li><strong>claims</strong> : sinistres, decision, montant approuve, cloture.</li>
        <li><strong>audit_logs</strong> : piste d audit des actions sensibles.</li>
    </ul>

    <h2>8. Securite et controles</h2>
    <ul>
        <li>Protection CSRF sur les formulaires sensibles.</li>
        <li>Controle des roles cote serveur sur toutes les actions metier.</li>
        <li>Validation stricte des champs via Validator.</li>
        <li>Journalisation des creations, decisions, connexions et suppressions.</li>
        <li>Blocage des modifications interdites, par exemple sur un dossier sinistre deja clos.</li>
    </ul>

    <h2>9. Points forts et pistes d evolution</h2>
    <table class="two-col">
        <tr>
            <td>
                <div class="card">
                    <h3>Points forts</h3>
                    <ul>
                        <li>Couverture fonctionnelle large pour un MVP assurance.</li>
                        <li>Architecture simple a deployer et a maintenir.</li>
                        <li>Regles sinistres configurables par produit.</li>
                        <li>Edition PDF deja integree.</li>
                    </ul>
                </div>
            </td>
            <td>
                <div class="card">
                    <h3>Evolutions naturelles</h3>
                    <ul>
                        <li>Notifications email pour validation et suivi.</li>
                        <li>MFA et rotation des mots de passe.</li>
                        <li>Dashboard plus graphique et exports metier.</li>
                        <li>Workflow de reinitialisation de mot de passe.</li>
                    </ul>
                </div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Rapport genere automatiquement a partir du projet ' . esc(APP_NAME) . ' pour documentation et presentation. Compagnie de reference : ' . esc(DEFAULT_COMPANY_NAME) . '.
    </div>
</body>
</html>';

$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isRemoteEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

file_put_contents($outputFile, $dompdf->output());

echo $outputFile;
