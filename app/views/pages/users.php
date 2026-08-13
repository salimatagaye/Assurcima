<section class="panel">
    <h2>Gestion des utilisateurs et roles</h2>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_user">

        <label>Nom d'utilisateur
            <input type="text" name="username" required>
        </label>

        <label>Nom complet
            <input type="text" name="full_name" required>
        </label>

        <label>Email
            <input type="email" name="email" required>
        </label>

        <label>Mot de passe temporaire
            <input type="password" name="password" required>
        </label>

        <label>Role
            <select name="role" required>
                <option value="client">Client</option>
                <option value="manager">Gestionnaire</option>
                <option value="admin">Admin</option>
            </select>
        </label>

        <button type="submit">Creer utilisateur</button>
    </form>
</section>

<section class="panel">
    <h3>Utilisateurs existants</h3>
    <?php $currentUserId = (int) (current_user()['id'] ?? 0); ?>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Role</th>
                <th>Statut</th>
                <th>Cree le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <?php $isCurrentUser = (int) $user['id'] === $currentUserId; ?>
                <tr>
                    <td><?= e((string) ($user['username'] ?? '')) ?></td>
                    <td><?= e($user['full_name']) ?></td>
                    <td><?= e((string) ($user['email'] ?? '-')) ?></td>
                    <td><span class="badge"><?= e($user['role']) ?></span></td>
                    <td><?= (int) $user['is_active'] === 1 ? 'Actif' : 'En attente' ?></td>
                    <td><?= e($user['created_at']) ?></td>
                    <td>
                        <?php if ($isCurrentUser): ?>
                            <span>Compte courant</span>
                        <?php else: ?>
                            <div class="inline-form">
                                <?php if ((int) $user['is_active'] !== 1): ?>
                                    <form method="post" class="inline-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="approve_user">
                                        <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                        <button type="submit">Valider</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" class="inline-form" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_user">
                                    <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                    <button type="submit">Supprimer</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
