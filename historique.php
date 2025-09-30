<?php
include_once 'script_historique.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques du Quiz</title>
    <link rel="stylesheet" href="style2.css">
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div class="navbar">
            <div class="navbar-logo">
                <img src="img/img1.avif" alt="Logo">
            </div>
            <div class="navbar-user-info">
                <span>Bonjour <?php echo $_SESSION['prenom'] . ' ' . $_SESSION['nom']; ?></span>
            </div>
            <div class="navbar-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
            <div class="navbar-links">
                <a href="quiz.php" class="nav-link">Retour au Quiz</a>
                <a href="logout.php" class="nav-button">Déconnexion</a>
            </div>
        </div>
    </div>

    <div class="container">
       
        <h1>Historique des Quiz pour <?= $user['prenom'] . ' ' . $user['nom']; ?></h1>
        <h2>Statistiques du Quiz</h2>
                <table >
                    <tr>
                        <th>Date</th>
                        <th>Score</th>
                        <th>Nombre de questions</th>
                        <th>Temps passé</th>
                    </tr>
                    <?php foreach ($results as $result): ?>
                    <tr>
                        <td><?= $result['quiz_date']; ?></td>
                        <td><?= $result['score']; ?></td>
                        <td><?= $result['total_questions']; ?></td>
                        <td><?= floor($result['time_spent'] / 60) . " minutes " . ($result['time_spent'] % 60) . " secondes"; ?></td>
                    </tr>
                    <?php endforeach; ?>
                  
                </table>

        <h2>Activité Globale</h2>
        <p>Nombre de tentatives : <?= $activity['quiz_attempts']; ?></p>
        <p>Temps total passé : <?= floor($activity['total_time_spent'] / 60) . " minutes " . ($activity['total_time_spent'] % 60) . " secondes"; ?></p>
        <p>Dernière tentative : <?= $activity['last_attempt']; ?></p>
           
     
    </div>
    <script src="script.js"></script>
</body>

</html>
