<?php
include_once 'db.php';
session_start();

// Rediriger si l'utilisateur n'est pas connecté
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Récupérer info de l'utilisateur
$stmt = $pdo->prepare("SELECT id, prenom, nom FROM joueur WHERE email = ?");
$stmt->execute([$_SESSION['email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer les résultats du quiz
$stmt = $pdo->prepare("SELECT quiz_date, score, total_questions, time_spent FROM quiz_results WHERE user_id = ?");
$stmt->execute([$user['id']]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer l'activité de l'utilisateur
$stmt = $pdo->prepare("SELECT quiz_attempts, total_time_spent, last_attempt FROM user_activity WHERE user_id = ?");
$stmt->execute([$user['id']]);
$activity = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['quiz_attempts' => 0, 'total_time_spent' => 0, 'last_attempt' => 'Jamais'];
?>
