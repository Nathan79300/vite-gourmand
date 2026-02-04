<?php $title = "Connexion"; ?>
<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Connexion</h1>

<form method="post" action="<?= url('login') ?>">
    <label>
        Email<br>
        <input type="email" name="email" required>
    </label>
    <br><br>

    <label>
        Mot de passe<br>
        <input type="password" name="password" required>
    </label>
    <br><br>

    <button type="submit">Se connecter</button>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>
