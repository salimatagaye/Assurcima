<?php if (empty($selectedClaim)): ?>
    <section class="panel"><p>Rapport de sinistre introuvable.</p></section>
<?php else: ?>
    <section class="panel printable">
        <h2>Rapport de sinistre</h2>
        <p><strong>Police:</strong> <?= e($selectedClaim['policy_number']) ?></p>
        <p><strong>Gestionnaire:</strong> <?= e($selectedClaim['manager_name']) ?></p>
        <p><strong>Date incident:</strong> <?= e($selectedClaim['incident_date']) ?></p>
        <p><strong>Date declaration:</strong> <?= e($selectedClaim['declaration_date']) ?></p>
        <p><strong>Description:</strong> <?= e($selectedClaim['description']) ?></p>
        <p><strong>Montant reclame:</strong> <?= e(money((float) $selectedClaim['claimed_amount'])) ?></p>
        <p><strong>Montant indemnisation:</strong> <?= e(money((float) $selectedClaim['approved_amount'])) ?></p>
        <p><strong>Decision:</strong> <?= e($selectedClaim['decision']) ?></p>
        <p><strong>Statut dossier:</strong> <?= e((string) ($selectedClaim['claim_case_status'] ?? 'open')) ?></p>
        <p><strong>Message client:</strong> <?= e((string) ($selectedClaim['decision_message'] ?? '')) ?></p>
        <p><strong>Ordre mission expertise:</strong> <?= e((string) $selectedClaim['expertise_order']) ?></p>

        <?php if (!empty($selectedClaim['attachment_path'])): ?>
            <p><strong>Piece jointe:</strong> <a href="<?= e($selectedClaim['attachment_path']) ?>" target="_blank">Voir le fichier</a></p>
        <?php endif; ?>

        <div class="doc-actions no-print">
            <button type="button" onclick="window.print()">Exporter PDF</button>
            <p>Ordre de reglement: verser <?= e(money((float) $selectedClaim['approved_amount'])) ?> au beneficiaire.</p>
        </div>
    </section>
<?php endif; ?>
