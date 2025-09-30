CREATE DATABASE quiz_db;
USE quiz_db;

CREATE TABLE joueur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE  quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    quiz_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES joueur(id)
);
CREATE TABLE user_activity (
    user_id INT NOT NULL,
    quiz_attempts INT DEFAULT 0,
    total_time_spent INT DEFAULT 0,
    last_attempt DATETIME,
    PRIMARY KEY (user_id),
    FOREIGN KEY (user_id) REFERENCES joueur(id)
);

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    reponse_1 VARCHAR(255) NOT NULL,
    reponse_2 VARCHAR(255) NOT NULL,
    reponse_3 VARCHAR(255) NOT NULL,
    reponse_4 VARCHAR(255) NOT NULL,
    correct_option CHAR(1) NOT NULL
);
INSERT INTO questions (question_text, reponse_1, reponse_2, reponse_3, reponse_4, correct_option) VALUES
("Combien de secondes constituent une journée ?", "3600 secondes", "21600 secondes", "86400 secondes", "604800 secondes", 'C'),
("Combien de dents possède un adulte normalement constitué ?", "28 dents", "30 dents", "34 dents", "32 dents", 'D'),
("Quel pays possède plus de lacs, que tout le reste du monde réuni ?", "Brésil", "Russie", "Canada", "France", 'C'),
("Quel est le pourcentage d'eau dans le corps humain pour un adulte ?", "65%", "50%", "80%", "35%", 'A'),
("Quel est l'ancien nom du royaume du Maroc ?", "Empire tetouan", "Royaume Haoussa", "Royaume du Saloum", "Empire chérifien", 'D');

ALTER TABLE quiz_results ADD COLUMN time_spent INT DEFAULT 0;


drop database quiz_db;
SELECT * FROM quiz_db.joueur;
SELECT * FROM quiz_db.quiz_results;
select*from quiz_db.user_activity ;
select*from   quiz_db.questions;