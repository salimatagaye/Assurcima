<section class="panel">
    <h2>Journal d'audit CIMA</h2>
    <p>Traque des operations sensibles: connexions, creations, decisions et exports PDF.</p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Utilisateur</th>
                <th>Role</th>
                <th>Evenement</th>
                <th>Entite</th>
                <th>ID entite</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($auditLogs as $log): ?>
                <tr>
                    <td><?= e($log['created_at']) ?></td>
                    <td><?= e((string) ($log['full_name'] ?? 'N/A')) ?></td>
                    <td><?= e((string) ($log['user_role'] ?? 'N/A')) ?></td>
                    <td><?= e($log['event_type']) ?></td>
                    <td><?= e((string) ($log['entity_type'] ?? 'N/A')) ?></td>
                    <td><?= e((string) ($log['entity_id'] ?? 'N/A')) ?></td>
                    <td><?= e((string) ($log['ip_address'] ?? 'N/A')) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
