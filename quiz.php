<?php
include_once 'script_quiz.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Culture Générale</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
<!-- Header -->
<div class="header">
    <div class="navbar">
        <div class="navbar-logo">
            <img src="img/img1.avif" alt="Logo">
        </div>
        <div class="navbar-user-info">
            <span>Bonjour <?php echo $prenom . ' ' . $nom; ?></span>
        </div>
        <div class="navbar-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="navbar-links">
            <a href="historique.php" class="nav-link">Mes Statistiques</a>
            <a href="logout.php" class="nav-button">Déconnexion</a>
        </div>
    </div>
</div>

<div class="deco">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
</div>
<div class="container">
    <h1 class="title">Quiz sur la Culture Générale</h1>
    <hr>

    <div id="container_quiz">
        <!-- Les questions et les réponses seront ajoutées ici -->
    </div>

    <button id="btn_demarrer">Commencer le Quiz</button>
    <div class="footer" id="footer" style="display:none;">
        <div class="nombre_question" style="display: inline-block;">
            <span id="nombre_de_question"></span>
        </div>
        <div class="div_chronometre" style="display: inline-block; ">
            <img src="stopwatch-icon.webp" width="20px" />
            <span class="temps_restant"></span>
        </div>
    </div>
</div>
<script>
    var questions = <?php echo json_encode($questions); ?>;
    var questionActuelle = 0;
    var score = 0;
    var containerQuiz = document.getElementById("container_quiz");
    var buttonDemarrer = document.getElementById("btn_demarrer");
    var footer = document.getElementById("footer");
    var nombreDeQuestion = document.getElementById("nombre_de_question");
    var tempsRestantSpan = document.querySelector(".temps_restant");
    var tempsRestant = 15;
    var timer;

    function afficherQuestion() {
        var question = questions[questionActuelle];
        containerQuiz.innerHTML = "<h2>" + question.question + "</h2>";

        for (var i = 0; i < question.reponses.length; i++) {
            var btn = document.createElement("button");
            btn.innerHTML = question.reponses[i];
            btn.onclick = function() {
                verifierReponse(this.innerHTML);
            };
            containerQuiz.appendChild(btn);
        }
        
        tempsRestant = 15;
        tempsRestantSpan.innerHTML = tempsRestant + "s";
        timer = setInterval(function() {
            tempsRestant--;
            tempsRestantSpan.innerHTML = tempsRestant + "s";
            if (tempsRestant === 0) {
                clearInterval(timer);
                verifierReponse("");
            }
        }, 1000);

        showProgress();
    }

    function verifierReponse(reponse) {
        clearInterval(timer);

        var reponsesButtons = document.querySelectorAll("#container_quiz button");
        var bonneReponse = questions[questionActuelle].reponses[questions[questionActuelle].bonneReponse];

       for (var i = 0; i < reponsesButtons.length; i++) {
        if (i === questions[questionActuelle].bonneReponse) {
            reponsesButtons[i].classList.add("correct");
        } else if (reponsesButtons[i].innerHTML === reponse) {
            reponsesButtons[i].classList.add("incorrect");
        }
        }

        if (reponse === bonneReponse) {
            score++;
        }

        questionActuelle++;

        setTimeout(function() {
            if (questionActuelle < questions.length) {
                afficherQuestion();
            } else {
                finQuiz();
            }
        }, 1000);
       //pour les button blanhe
        reponsesButtons.forEach(function(button) {
            button.disabled = true;
        });
    }

    var startTime = new Date().getTime();
    function finQuiz() {
        var endTime = new Date().getTime();
        var timeSpent = Math.floor((endTime - startTime) / 1000);
        containerQuiz.innerHTML = "<h2>Votre score final est de " + score + " sur " + questions.length + "</h2>";
        buttonDemarrer.style.display = "block";
        buttonDemarrer.innerHTML = "Recommencer le Quiz";
        footer.style.display = "none";

        
        fetch('enregistrer_resultats.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                user_id: <?php echo (int)$_SESSION['joueur_id']; ?>,
                score: score,
                total_questions: questions.length,
                timeSpent: timeSpent
            })
        });
    }

    buttonDemarrer.onclick = function() {
        questionActuelle = 0;
        score = 0;
        afficherQuestion();
        buttonDemarrer.style.display = "none";
        footer.style.display = "block";
    };

    function showProgress() {
        var nombreQuestionActuelle = questionActuelle + 1;
        if (questionActuelle < questions.length) {
            footer.style.display = "block";
            nombreDeQuestion.innerHTML = nombreQuestionActuelle + " de " + questions.length + " questions";
        } else {
            footer.style.display = "none";
        }
    }
</script>
<script src="script.js"></script>
</body>
</html>
