<?php
include_once 'script_inscription.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm() {
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;
            var confirm_password = document.getElementById("confirm_password").value;
            var emailRegex = /.+@.+\..+/; 
            var passwordRegex = /^.{6,}$/; 

            if (email === "" || password === "" || confirm_password === "") {

                alert("Veuillez remplir tous les champs.");
                return false;
            }
            if (!emailRegex.test(email)) {
                alert("Veuillez entrer une adresse e-mail valide.");
                return false;
            }
            if (!passwordRegex.test(password)) {
            alert("Le mot de passe doit contenir au moins 6 caractères.");
            return false;
        }
        }
    </script>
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
    <h1>Inscription</h1>
    <form action="" method="post" onsubmit="return validateForm()">
        <div class="input-row">
            <div class="input-group">
                <label for="prenom">Prénom :</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>
            <div class="input-group">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" required>
            </div>
        </div>
        <div class="input-group">
            <label for="email">E-mail :</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="input-row">
            <div class="input-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="input-group">
                <label for="confirm_password">Confirmez le mot de passe :</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
        </div>
        <button type="submit" class="login-button">S'inscrire</button>
        <p><a href="login.php">Déjà inscrit ? Connectez-vous ici.</a></p>
    </form>
    <?php if (!empty($errorMessage)): ?>
        <p class="error"><?= $errorMessage ?></p>
    <?php endif; ?>
</div>
<script src="script.js"></script>
</body>
</html>
