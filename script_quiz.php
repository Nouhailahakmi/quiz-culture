<?php
include_once 'db.php';


// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
} 

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Assainir et récupérer les variables de session
$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];

// Récupérer les questions de la base de données
$questions = [];
$sql = "SELECT * FROM questions";
$stmt = $pdo->prepare($sql);
$stmt->execute();
//récupère toutes les lignes de résultat 
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$option = ['A' => 0, 'B' => 1, 'C' => 2, 'D' => 3];


    foreach ($rows as $questionData) {
        //ajoute une nouvelle question au tableau $questions
        $questions[] = [
            'question' => $questionData['question_text'],
            'reponses' => [
                $questionData['reponse_1'],
                $questionData['reponse_2'],
                $questionData['reponse_3'],
                $questionData['reponse_4'],
            ],
            'bonneReponse' => $option[$questionData['correct_option']]
        ];
    }


?>