
<?php
include_once 'script_login.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
   
</head>
<body>
    <div class="navbar">
        <div class="navbar-logo">
            <img src="img/img1.avif" alt="Logo">
        </div>
        <div class="navbar-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="navbar-links">
            <a href="accueil.php" class="nav-link">Accueil</a>
            <a href="login.php" class="nav-button">Se connecter</a>
        </div>
    </div>

    <div class="decorative-elements">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="container">
        <h1>Connexion</h1>
        <form action="" method="post" onclick=validateForm()>
            <div class="input-group">
                <label for="email">E-mail :</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="input-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="login-button">Se connecter</button>
            <p><a href="inscription.php">Pas encore inscrit ? Créez un compte ici.</a></p>
        </form>
        <?php if ($errorMessage): ?>
            <p class="error"><?= $errorMessage ?></p>
        <?php endif; ?>
    </div>
    <script src="script.js"></script>
</body>
</html>
