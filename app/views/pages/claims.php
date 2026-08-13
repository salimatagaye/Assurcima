<section class="panel">
    <h2>Declaration de sinistre</h2>
    <form method="post" enctype="multipart/form-data" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_claim">

        <label>Contrat
            <select name="contract_id" required>
                <?php foreach ($contracts as $contract): ?>
                    <option value="<?= (int) $contract['id'] ?>"><?= e($contract['policy_number']) ?> - <?= e($contract['customer_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <?php if (can(['admin', 'manager'])): ?>
            <label>Gestionnaire assigne
                <input type="text" name="manager_name" required>
            </label>
        <?php else: ?>
            <input type="hidden" name="manager_name" value="A affecter">
        <?php endif; ?>

        <label>Date incident
            <input type="date" name="incident_date" required>
        </label>

        <label>Date declaration
            <input type="date" name="declaration_date" required>
        </label>

        <label>Montant reclame
            <input type="number" step="0.01" min="0" name="claimed_amount" required>
        </label>

        <?php if (can(['admin', 'manager'])): ?>
            <label>Franchise
                <input type="number" step="0.01" min="0" name="franchise" value="10000" required>
            </label>

            <label>Plafond
                <input type="number" step="0.01" min="0" name="plafond" value="500000" required>
            </label>

            <label>Vetuste (%)
                <input type="number" step="0.01" min="0" max="100" name="vetuste_percent" value="5" required>
            </label>
        <?php else: ?>
            <div class="field-info full">
                Les champs franchise, plafond, vetuste et expertise sont definis automatiquement selon les regles du produit assure.
            </div>
        <?php endif; ?>

        <?php if (can(['admin', 'manager'])): ?>
            <label>Decision
                <select name="decision" required>
                    <option value="accepted">Accepte</option>
                    <option value="partial">Partiel</option>
                    <option value="refused">Refuse</option>
                </select>
            </label>

            <label class="full">Message au client (obligatoire en cas de refus)
                <textarea name="decision_message" rows="2" placeholder="Motif du refus et orientation client"></textarea>
            </label>
        <?php else: ?>
            <input type="hidden" name="decision" value="partial">
        <?php endif; ?>

        <?php if (can(['admin', 'manager'])): ?>
            <label>
                <input type="checkbox" name="expertise_required" value="1">
                Expertise requise
            </label>

            <label class="full">Ordre de mission expertise
                <input type="text" name="expertise_order" placeholder="Ex: Mission expertise auto Dakar Nord">
            </label>
        <?php endif; ?>

        <label class="full">Description
            <textarea name="description" rows="3" required></textarea>
        </label>

        <label class="full">Pieces jointes
            <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
        </label>

        <button type="submit">Enregistrer le sinistre</button>
    </form>
</section>

<section class="panel">
    <h3>Suivi sinistres et indemnisations</h3>
    <table>
        <thead>
            <tr>
                <th>Police</th>
                <th>Gestionnaire</th>
                <th>Montant reclame</th>
                <th>Indemnisation</th>
                <th>Decision</th>
                <th>Dossier</th>
                <th>Message client</th>
                <th>Traitement</th>
                <th>Rapport</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($claims as $claim): ?>
                <tr>
                    <td><?= e($claim['policy_number']) ?></td>
                    <td><?= e($claim['manager_name']) ?></td>
                    <td><?= e(money((float) $claim['claimed_amount'])) ?></td>
                    <td><?= e(money((float) $claim['approved_amount'])) ?></td>
                    <td><span class="badge"><?= e($claim['decision']) ?></span></td>
                    <td><span class="badge"><?= e((string) ($claim['claim_case_status'] ?? 'open')) ?></span></td>
                    <td><?= e((string) ($claim['decision_message'] ?? '')) ?></td>
                    <td>
                        <?php if (can(['admin', 'manager'])): ?>
                            <?php $isClosed = (($claim['claim_case_status'] ?? 'open') === 'closed'); ?>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="review_claim">
                                <input type="hidden" name="claim_id" value="<?= (int) $claim['id'] ?>">
                                <input type="text" name="manager_name" value="<?= e($claim['manager_name'] === 'A affecter' ? (string) (current_user()['full_name'] ?? '') : $claim['manager_name']) ?>" <?= $isClosed ? 'disabled' : '' ?> required>
                                <select name="decision" <?= $isClosed ? 'disabled' : '' ?> required>
                                    <option value="accepted" <?= $claim['decision'] === 'accepted' ? 'selected' : '' ?>>Accepte</option>
                                    <option value="partial" <?= $claim['decision'] === 'partial' ? 'selected' : '' ?>>Partiel</option>
                                    <option value="refused" <?= $claim['decision'] === 'refused' ? 'selected' : '' ?>>Refuse</option>
                                </select>
                                <input type="text" name="decision_message" value="<?= e((string) ($claim['decision_message'] ?? '')) ?>" placeholder="Message client (requis si refuse)" <?= $isClosed ? 'disabled' : '' ?>>
                                <button type="submit" <?= $isClosed ? 'disabled' : '' ?>><?= $isClosed ? 'Dossier classe' : 'Valider decision' ?></button>
                            </form>
                        <?php else: ?>
                            <span>-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="button-link" href="index.php?page=claim_pdf&id=<?= (int) $claim['id'] ?>" target="_blank">Rapport PDF</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
