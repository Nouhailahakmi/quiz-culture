<?php
include_once 'db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
} 

$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $errorMessage = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT * FROM joueur WHERE email = ?");
        $stmt->execute([$email]);
        $existingUser = $stmt->fetch();

        if ($existingUser) {
            $errorMessage = "L'email est déjà pris. Veuillez en choisir un autre.";
        } else {
            // Hacher le mot de passe et insérer l'utilisateur
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO joueur (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nom, $prenom, $email, $hashed_password])) {
                $_SESSION['email'] = $email;
                header("Location: login.php");
                exit();
            } 
        }
    }
}
?>
