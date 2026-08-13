<section class="panel">
    <h2>Regles sinistres par produit</h2>
    <p>Ces parametres sont appliques automatiquement aux declarations client et ne sont pas modifiables par le client.</p>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Franchise</th>
                <th>Plafond</th>
                <th>Vetuste (%)</th>
                <th>Expertise requise</th>
                <th>Maj</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($claimRules as $rule): ?>
                <tr>
                    <td><?= e($rule['product_name']) ?> (<?= e($rule['product_code']) ?>)</td>
                    <td>
                        <form method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_claim_rule">
                            <input type="hidden" name="rule_id" value="<?= (int) $rule['id'] ?>">
                            <input type="number" name="franchise" min="0" step="0.01" value="<?= e((string) $rule['franchise']) ?>" required>
                    </td>
                    <td>
                            <input type="number" name="plafond" min="0" step="0.01" value="<?= e((string) $rule['plafond']) ?>" required>
                    </td>
                    <td>
                            <input type="number" name="vetuste_percent" min="0" max="100" step="0.01" value="<?= e((string) $rule['vetuste_percent']) ?>" required>
                    </td>
                    <td>
                            <select name="expertise_required" required>
                                <option value="1" <?= (int) $rule['expertise_required'] === 1 ? 'selected' : '' ?>>Oui</option>
                                <option value="0" <?= (int) $rule['expertise_required'] === 0 ? 'selected' : '' ?>>Non</option>
                            </select>
                    </td>
                    <td><?= e((string) $rule['updated_at']) ?></td>
                    <td>
                            <button type="submit">Enregistrer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
