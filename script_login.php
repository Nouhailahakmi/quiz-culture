<?php
// Inclusion du fichier de connexion à la base de données
include_once 'db.php';

// Vérification de l'état de la session, démarrage si elle n'est pas encore active
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Initialisation du message d'erreur pour le formulaire de connexion
$errorMessage = '';

// Vérification si la requête est de type POST (soumission du formulaire)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération de l'e-mail soumis via le formulaire
    $email = $_POST['email'];

    // Récupération du mot de passe soumis via le formulaire
    $password = $_POST['password'];

    // Préparation de la requête SQL pour rechercher l'utilisateur par son e-mail dans la base de données
    $stmt = $pdo->prepare("SELECT * FROM joueur WHERE email = ?");
    
    // Exécution de la requête avec l'e-mail fourni
    $stmt->execute([$email]);

    // Récupération des informations de l'utilisateur
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérification si l'utilisateur existe dans la base de données
    if (!$user) {
        // E-mail incorrect, mise à jour du message d'erreur
        $errorMessage = "E-mail incorrect.";
    } elseif (!password_verify($password, $user['mot_de_passe'])) {
        // Mot de passe incorrect, mise à jour du message d'erreur
        $errorMessage = "Mot de passe incorrect.";
    } else {
        // Connexion réussie, stockage des informations utilisateur dans la session
        $_SESSION['email'] = $email;
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['joueur_id'] = $user['id'];

        // Redirection vers la page du quiz après la connexion réussie
        header("Location: quiz.php");
        exit();
    }
}
?>