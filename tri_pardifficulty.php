<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Plateforme pour réussir votre code de conduite.">
    <meta name="author" content="">
    <title>Quiz - Page 1</title>

    <!-- Liens CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
   <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/templatemo-topic-listing.css" rel="stylesheet">
   <link href="examen1.css" rel="stylesheet">


</head>

<body class="topics-listing-page" id="top">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <img src="path-to-your-logo.png" alt="Logo" class="logo"> 
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-lg-5 me-lg-auto">
                    <li class="nav-item"><a class="nav-link click-scroll" href="index.html#section_1">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link click-scroll" href="index.html#section_2">Cours</a></li>
                    <li class="nav-item"><a class="nav-link click-scroll" href="index.html#section_3">Événement</a></li>
                    <li class="nav-item"><a class="nav-link click-scroll" href="examen1.php">quiz</a></li>
                    <li class="nav-item"><a class="nav-link click-scroll" href="index.html#section_4">FAQs</a></li>
                    <li class="nav-item"><a class="nav-link click-scroll" href="index.html#section_5">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Section Introduction -->
    <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 mx-auto text-center">
                    <h1 class="text-white animated-heading" style="font-size: 3rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                        Profitez de nos leçons gratuites !
                    </h1>
                    <h6 style="font-size: 1.25rem; color: #f1c40f; font-weight: 400; letter-spacing: 1px;">
                        La meilleure plateforme pour réussir votre code de conduite
                    </h6>
                </div>
            </div>
        </div>
    </section><?php
require_once '../../controller/reponsecontrolleur.php';
$controllerc = new reponseController();
$reponses = $controllerc->displayAllReponses(); // Toutes les réponses

include_once '../../controller/quizcontroller.php';
$controller = new quizController();
$quizzes = $controller->displayAllquizzes(); // Fonction qui récupère tous les quiz

// Trier les quiz par difficulté (easy, medium, hard)
usort($quizzes, function($a, $b) {
    // Défini un tableau d'ordre de priorité pour les difficultés
    $difficulty_order = ['easy' => 1, 'medium' => 2, 'hard' => 3];

    // Convertir les valeurs de difficulté en minuscules pour éviter les erreurs de casse
    $a_difficulty = strtolower($a['difficulty']);
    $b_difficulty = strtolower($b['difficulty']);

    return $difficulty_order[$a_difficulty] <=> $difficulty_order[$b_difficulty];
});
?>

<main class="quiz-container">
    <?php foreach ($quizzes as $quiz): ?>
        <div class="quiz-item">
            <div class="question-section">
                <h4 class="question-title"><?php echo htmlspecialchars($quiz['title']); ?></h4>
                <p class="question-category"><strong>Catégorie :</strong> <?php echo htmlspecialchars($quiz['category']); ?></p>
                <p class="question-difficulty"><strong>Difficulté :</strong> <?php echo htmlspecialchars($quiz['difficulty']); ?></p>
            </div>
            <div class="answers-section">
                <?php
                // Filtrer les réponses qui correspondent à la question en fonction de l'ID de la question
                $filtered_reponses = array_filter($reponses, function($reponse) use ($quiz) {
                    return $reponse['idrr'] == $quiz['id_rep']; // ID de la réponse correspond à l'ID de la question
                });

                // Optionnel : trier les réponses par la propriété 'is_correct'
                usort($filtered_reponses, function($a, $b) {
                    return $a['is_correct'] <=> $b['is_correct']; // Trier par correct ou non
                });

                foreach ($filtered_reponses as $reponse):
                ?>
                    <button class="btn btn-outline-danger p-3" onclick="showCorrectAnswer(<?php echo $quiz['id_rep']; ?>, <?php echo $reponse['is_correct']; ?>)">
                        <?php echo htmlspecialchars($reponse['reponsem']); ?>
                    </button>
                <?php endforeach; ?>
                <p id="correct-answer-<?php echo $quiz['id_rep']; ?>" class="correct-answer" style="display: none; color: green; font-weight: bold;">
                    Bonne réponse : <?php 
                        foreach ($filtered_reponses as $reponse) {
                            if ($reponse['idrr'] == $quiz['id_rep'] && $reponse['is_correct'] == 1) {
                                echo htmlspecialchars($reponse['reponsem']);
                            }
                        }
                    ?>
                </p>
            </div>
        </div>
    <?php endforeach; ?>
</main>
<script>
let correctAnswersCount = 0;
    function showCorrectAnswer(quizId,  iscorrect) {
        // Afficher une alerte pour la réponse choisie
        if (iscorrect == 1) {
            alert('Bonne réponse ! ');
            correctAnswersCount++; 
        } else {
            alert('Mauvaise réponse ! ❌');
        }
        document.getElementById('correct-answers-count').innerText = "Bonnes réponses : " + correctAnswersCount;

        // Rendre visible la bonne réponse
        const correctAnswerElement = document.getElementById("correct-answer-" + quizId);
        correctAnswerElement.style.display = "block";
    }
</script>
<div id="correct-answers-count" style="font-size: 1.25rem; font-weight: bold; margin: 20px 0;">
    Bonnes réponses : 0
</div>
 <!-- Footer -->
 <footer class="site-footer section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-6">
                    <h6 class="site-footer-title mb-3">Ressources</h6>
                    <ul class="site-footer-links">
                        <li><a href="#" class="site-footer-link">Accueil</a></li>
                        <li><a href="#" class="site-footer-link">Cours</a></li>
                        <li><a href="#" class="site-footer-link">Quiz</a></li>
                        <li><a href="#" class="site-footer-link">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 col-6">
                    <h6 class="site-footer-title mb-3">Informations</h6>
                    <p class="text-white d-flex mb-1"><a href="tel:305-240-9671" class="site-footer-link">305-240-9671</a></p>
                    <p class="text-white d-flex"><a href="mailto:info@company.com" class="site-footer-link">info@company.com</a></p>
                </div>

                <div class="col-lg-3 col-md-4 col-12 ms-auto">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">Français</button>
                        <ul class="dropdown-menu">
                            <li><button class="dropdown-item">Arabe</button></li>
                            <li><button class="dropdown-item">Anglais</button></li>
                        </ul>
                    </div>
                    <p class="copyright-text mt-lg-5 mt-4">Copyright © 2024. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>