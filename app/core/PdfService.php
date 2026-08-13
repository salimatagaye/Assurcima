<?php

declare(strict_types=1);

use Dompdf\Dompdf;
use Dompdf\Options;

final class PdfService
{
    public static function streamPolicy(array $contract): void
    {
        $html = self::wrapHtml('Police d\'assurance', '
            <p><strong>Compagnie:</strong> ' . e(DEFAULT_COMPANY_NAME) . '</p>
            <p><strong>Numero police:</strong> ' . e($contract['policy_number']) . '</p>
            <p><strong>Souscripteur:</strong> ' . e($contract['customer_name']) . '</p>
            <p><strong>Email:</strong> ' . e($contract['customer_email']) . '</p>
            <p><strong>Produit:</strong> ' . e($contract['product_name']) . '</p>
            <p><strong>Periode:</strong> ' . e($contract['start_date']) . ' au ' . e($contract['end_date']) . '</p>
            <p><strong>Cotisation:</strong> ' . e(money((float) $contract['premium_amount'])) . '</p>
            <p><strong>Periodicite:</strong> ' . e($contract['periodicity']) . '</p>
            <p><strong>KYC:</strong> ' . e($contract['kyc_status']) . '</p>
        ');

        self::stream('police-' . $contract['policy_number'] . '.pdf', $html);
    }

    public static function streamAttestation(array $contract): void
    {
        $html = self::wrapHtml('Attestation d\'assurance', '
            <p>Nous attestons que <strong>' . e($contract['customer_name']) . '</strong> est couvert par la police <strong>' . e($contract['policy_number']) . '</strong>.</p>
            <p>Produit: ' . e($contract['product_name']) . '</p>
            <p>Validite: du ' . e($contract['start_date']) . ' au ' . e($contract['end_date']) . '</p>
            <p>Delivre le ' . e(date('Y-m-d')) . ' a Dakar.</p>
        ');

        self::stream('attestation-' . $contract['policy_number'] . '.pdf', $html);
    }

    public static function streamClaimReport(array $claim): void
    {
        $html = self::wrapHtml('Rapport de sinistre', '
            <p><strong>Police:</strong> ' . e($claim['policy_number']) . '</p>
            <p><strong>Gestionnaire:</strong> ' . e($claim['manager_name']) . '</p>
            <p><strong>Date incident:</strong> ' . e($claim['incident_date']) . '</p>
            <p><strong>Date declaration:</strong> ' . e($claim['declaration_date']) . '</p>
            <p><strong>Description:</strong> ' . e($claim['description']) . '</p>
            <p><strong>Montant reclame:</strong> ' . e(money((float) $claim['claimed_amount'])) . '</p>
            <p><strong>Montant indemnisation:</strong> ' . e(money((float) $claim['approved_amount'])) . '</p>
            <p><strong>Decision:</strong> ' . e($claim['decision']) . '</p>
            <p><strong>Ordre mission expertise:</strong> ' . e((string) $claim['expertise_order']) . '</p>
            <p><strong>Ordre de reglement:</strong> verser ' . e(money((float) $claim['approved_amount'])) . ' au beneficiaire.</p>
        ');

        self::stream('rapport-sinistre-' . (int) $claim['id'] . '.pdf', $html);
    }

    private static function stream(string $filename, string $html): void
    {
        if (!class_exists(Dompdf::class)) {
            throw new RuntimeException('Dompdf n\'est pas installe. Installez-le avec Composer: composer require dompdf/dompdf');
        }

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }

    private static function wrapHtml(string $title, string $body): string
    {
        return '<!doctype html>
            <html lang="fr">
            <head>
                <meta charset="utf-8">
                <style>
                    body{font-family:DejaVu Sans,sans-serif;color:#13232f;font-size:14px;line-height:1.45;margin:28px}
                    h1{font-size:20px;border-bottom:2px solid #0d9488;padding-bottom:8px}
                    p{margin:8px 0}
                </style>
            </head>
            <body>
                <h1>' . e($title) . '</h1>
                ' . $body . '
            </body>
            </html>';
    }
}
