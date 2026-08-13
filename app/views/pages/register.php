<section class="hero">
    <h2>Demande d'inscription client</h2>
    <p>Creez votre acces avec un nom d'utilisateur et un mot de passe. Un administrateur devra valider le compte avant votre premiere connexion.</p>
</section>

<section class="panel auth-panel">
    <h3>Inscription</h3>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="register_client">

        <label>Nom d'utilisateur
            <input type="text" name="username" required>
        </label>

        <label>Nom complet
            <input type="text" name="full_name" required>
        </label>

        <label>Email
            <input type="email" name="email" required>
        </label>

        <label>Mot de passe
            <input type="password" name="password" required>
        </label>

        <button type="submit">Demander l'inscription</button>
    </form>

    <p>Le mot de passe doit contenir au moins 8 caracteres avec majuscule, minuscule, chiffre et caractere special.</p>
    <p>Vous avez deja un compte valide ? <a href="index.php?page=login">Connectez-vous</a>.</p>
</section>
