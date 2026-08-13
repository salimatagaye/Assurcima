<section class="panel auth-panel">
    <h2>Connexion securisee</h2>
    <p>Connectez-vous avec votre nom d'utilisateur ou votre email une fois votre compte valide.</p>

    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="login">

        <label>Identifiant
            <input type="text" name="identifier" required>
        </label>

        <label>Mot de passe
            <input type="password" name="password" required>
        </label>

        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="index.php?page=register">Demander une inscription client</a>.</p>
</section>
