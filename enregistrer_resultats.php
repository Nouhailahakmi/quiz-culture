<?php
include_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // convertit ces données JSON en un tableau PHP
    $data = json_decode(file_get_contents('php://input'), true);

    $stmt = $pdo->prepare("
        INSERT INTO quiz_results (user_id, score, total_questions, quiz_date, time_spent)
        VALUES (:user_id, :score, :total_questions, NOW(), :time_spent)
    ");
    $stmt->execute([
        ':user_id' => $data['user_id'],
        ':score' => $data['score'],
        ':total_questions' => $data['total_questions'],
        ':time_spent' => $data['timeSpent']
    ]);

  
    $stmt = $pdo->prepare("
        INSERT INTO user_activity (user_id, quiz_attempts, total_time_spent, last_attempt)
        VALUES (:user_id, 1, :time_spent, NOW())
        ON DUPLICATE KEY UPDATE
        quiz_attempts = quiz_attempts + 1,
        total_time_spent = total_time_spent + :time_spent,
        last_attempt = NOW()
    ");
    $stmt->execute([
        ':user_id' => $data['user_id'],
        ':time_spent' => $data['timeSpent']
    ]);
}
?>
