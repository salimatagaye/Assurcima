<section class="panel">
    <h2>Devis en ligne</h2>
    <?php $user = current_user(); ?>
    <?php if (can(['client'])): ?>
        <p class="field-info">Vos nom, prenom et email sont recuperes automatiquement depuis votre compte.</p>
    <?php endif; ?>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_quote">

        <label>Nom client
            <input type="text" name="customer_name" value="<?= e((string) ($user['full_name'] ?? '')) ?>" <?= can(['client']) ? 'readonly' : '' ?> required>
        </label>

        <label>Email
            <input type="email" name="customer_email" value="<?= e((string) ($user['email'] ?? '')) ?>" <?= can(['client']) ? 'readonly' : '' ?> required>
        </label>

        <label>Telephone
            <input type="text" name="customer_phone" value="<?= e((string) ($user['phone'] ?? '')) ?>" placeholder="Telephone a completer si besoin" required>
        </label>

        <label>Produit
            <select name="product_id" required>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['id'] ?>"><?= e($product['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Montant couverture
            <input type="number" step="0.01" min="10000" name="coverage_amount" required>
        </label>

        <label>Periodicite
            <select name="frequency" required>
                <option value="monthly">Mensuelle</option>
                <option value="quarterly">Trimestrielle</option>
                <option value="semiannual">Semestrielle</option>
                <option value="annual">Annuelle</option>
            </select>
        </label>

        <label>Score de risque (0-100)
            <input type="number" min="0" max="100" name="risk_score" value="20" required>
        </label>

        <label class="full">Questionnaire adapte
            <textarea name="questionnaire" rows="3" required placeholder="Informations vehicule, logement, antecedents, etc."></textarea>
        </label>

        <button type="submit">Calculer et enregistrer le devis</button>
    </form>
</section>

<section class="panel">
    <h3>Historique des devis</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Client</th>
                <th>Produit</th>
                <th>Cotisation estimee</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quotes as $quote): ?>
                <tr>
                    <td><?= e($quote['created_at']) ?></td>
                    <td><?= e($quote['customer_name']) ?></td>
                    <td><?= e($quote['product_name']) ?></td>
                    <td><?= e(money((float) $quote['premium_estimate'])) ?></td>
                    <td><span class="badge"><?= e($quote['status']) ?></span></td>
                    <td>
                        <?php if (can(['client']) && $quote['status'] === 'draft'): ?>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="submit_quote">
                                <input type="hidden" name="quote_id" value="<?= (int) $quote['id'] ?>">
                                <button type="submit">Soumettre</button>
                            </form>
                        <?php elseif (can(['client']) && $quote['status'] === 'submitted'): ?>
                            <span>Soumis au gestionnaire</span>
                        <?php elseif ($quote['status'] !== 'approved' && can(['admin', 'manager'])): ?>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="subscribe">
                                <input type="hidden" name="quote_id" value="<?= (int) $quote['id'] ?>">
                                <input type="date" name="start_date" required>
                                <input type="date" name="end_date" required>
                                <select name="kyc_status" required>
                                    <option value="pending">KYC pending</option>
                                    <option value="validated">KYC valide</option>
                                    <option value="rejected">KYC refuse</option>
                                </select>
                                <input type="text" name="signature" placeholder="Signature electronique" required>
                                <button type="submit">Souscrire</button>
                            </form>
                        <?php elseif ($quote['status'] !== 'approved'): ?>
                            <span>En attente de soumission</span>
                        <?php else: ?>
                            <span class="ok">Souscrit</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
