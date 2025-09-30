<?php
session_start();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil du Quiz</title>
    <link rel="stylesheet" href="styl.css">
    
</head>
<body>
    <!-- En-tête -->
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

<div class="section">
    <div class="container">
        <div class="content">
            <h1 class="title">Bienvenue sur notre Quiz !</h1>
            <p class="text">Nous sommes ravis de vous accueillir sur notre plateforme de quiz de culture générale. Préparez-vous à tester vos connaissances avec des questions passionnantes sur une variété de sujets.</p>
            <p class="text">Rejoignez-nous et découvrez si vous pouvez atteindre le sommet du classement !</p>
            <a href="inscription.php" class="button">Inscrivez-vous maintenant</a>
        </div>
        <div class="image-circle">
            <img src="img/img1.avif" alt="Aventure Épique">
        </div>
    </div>
</div>

   
    <script src="script.js"></script>
  
</body>
</html>
