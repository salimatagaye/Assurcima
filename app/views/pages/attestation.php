<?php if (empty($selectedContract)): ?>
    <section class="panel"><p>Attestation introuvable.</p></section>
<?php else: ?>
    <section class="panel printable">
        <h2>Attestation d'assurance</h2>
        <p>Nous attestons que <strong><?= e($selectedContract['customer_name']) ?></strong> est couvert par la police <strong><?= e($selectedContract['policy_number']) ?></strong>.</p>
        <p>Produit: <?= e($selectedContract['product_name']) ?></p>
        <p>Validite: du <?= e($selectedContract['start_date']) ?> au <?= e($selectedContract['end_date']) ?></p>
        <p>Delivre le <?= e(date('Y-m-d')) ?> a Dakar.</p>

        <div class="signature-box">
            <p>Signature et cachet compagnie</p>
        </div>

        <div class="doc-actions no-print">
            <button type="button" onclick="window.print()">Exporter PDF</button>
        </div>
    </section>
<?php endif; ?>
