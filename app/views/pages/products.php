<section class="panel">
    <h2>Catalogue des produits</h2>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Description</th>
                <th>Taux de base</th>
                <th>Cotisation minimale</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= e($product['name']) ?></td>
                    <td><?= e($product['description']) ?></td>
                    <td><?= e((string) $product['base_rate']) ?>%</td>
                    <td><?= e(money((float) $product['min_premium'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
