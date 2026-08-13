<section class="panel">
    <h2>Contrats et polices</h2>
    <table>
        <thead>
            <tr>
                <th>Police</th>
                <th>Client</th>
                <th>Produit</th>
                <th>Periode</th>
                <th>Cotisation</th>
                <th>KYC</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contracts as $contract): ?>
                <tr>
                    <td><?= e($contract['policy_number']) ?></td>
                    <td><?= e($contract['customer_name']) ?></td>
                    <td><?= e($contract['product_name']) ?></td>
                    <td><?= e($contract['start_date']) ?> - <?= e($contract['end_date']) ?></td>
                    <td><?= e(money((float) $contract['premium_amount'])) ?></td>
                    <td><span class="badge"><?= e($contract['kyc_status']) ?></span></td>
                    <td>
                        <a class="button-link" href="index.php?page=policy_pdf&id=<?= (int) $contract['id'] ?>" target="_blank">Police PDF</a>
                        <a class="button-link" href="index.php?page=attestation_pdf&id=<?= (int) $contract['id'] ?>" target="_blank">Attestation</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
