<section class="panel">
    <h2>Statistiques: sinistralite et ratio S/P</h2>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Total cotisations</th>
                <th>Total sinistres</th>
                <th>Ratio S/P</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($report as $row): ?>
                <tr>
                    <td><?= e($row['product_name']) ?></td>
                    <td><?= e(money((float) $row['total_cotisations'])) ?></td>
                    <td><?= e(money((float) $row['total_sinistres'])) ?></td>
                    <td><?= e((string) $row['ratio_sp']) ?>%</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
