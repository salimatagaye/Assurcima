<?php if (empty($selectedContract)): ?>
    <section class="panel"><p>Police introuvable.</p></section>
<?php else: ?>
    <section class="panel printable">
        <h2>Police d'assurance</h2>
        <p><strong>Compagnie:</strong> <?= e(DEFAULT_COMPANY_NAME) ?></p>
        <p><strong>Numero police:</strong> <?= e($selectedContract['policy_number']) ?></p>
        <p><strong>Souscripteur:</strong> <?= e($selectedContract['customer_name']) ?></p>
        <p><strong>Email:</strong> <?= e($selectedContract['customer_email']) ?></p>
        <p><strong>Produit:</strong> <?= e($selectedContract['product_name']) ?></p>
        <p><strong>Periode:</strong> <?= e($selectedContract['start_date']) ?> au <?= e($selectedContract['end_date']) ?></p>
        <p><strong>Cotisation:</strong> <?= e(money((float) $selectedContract['premium_amount'])) ?></p>
        <p><strong>Periodicite:</strong> <?= e($selectedContract['periodicity']) ?></p>
        <p><strong>KYC:</strong> <?= e($selectedContract['kyc_status']) ?></p>

        <div class="doc-actions no-print">
            <button type="button" onclick="window.print()">Exporter PDF</button>
        </div>
    </section>
<?php endif; ?>
