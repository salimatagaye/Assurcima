<section class="panel">
    <h2>Gestion des cotisations</h2>
    <table>
        <thead>
            <tr>
                <th>Police</th>
                <th>Echeance</th>
                <th>Montant</th>
                <th>Prelevement auto</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contributions as $item): ?>
                <tr>
                    <td><?= e($item['policy_number']) ?></td>
                    <td><?= e($item['due_date']) ?></td>
                    <td><?= e(money((float) $item['amount'])) ?></td>
                    <td><?= (int) $item['auto_debit'] === 1 ? 'Oui' : 'Non' ?></td>
                    <td><span class="badge"><?= e($item['status']) ?></span></td>
                    <td>
                        <?php if ($item['status'] !== 'paid'): ?>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="mark_contribution_paid">
                                <input type="hidden" name="contribution_id" value="<?= (int) $item['id'] ?>">
                                <button type="submit">Marquer payee</button>
                            </form>
                        <?php else: ?>
                            <span class="ok">Reglee</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
