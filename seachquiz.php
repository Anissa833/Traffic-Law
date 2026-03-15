<?php
include_once "../../controller/reponsecontrolleur.php";
$reponseC = new reponseC();

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"]=="POST") {
if (isset($_POST['reponse']) && isset($_POST['search'])) {
    $id=$_POST['reponse'];
    $list = $reponseC->affichequizid($id);
    //$reponses=$reponseC->affichereponses($idrr);
}
}
?>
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
    </section>
<!DOCTYPE html>
<head>
    <title>recherche de quiz</title>
</head>
<body>
    <h1>recherche de quiz par reponse</h1>
    <form action="" method="POST">
        <label for="reponse">selectionner une reponse:</label>
        <select name="reponse" id="reponse">
            /*<?php
            /*foreach($reponses as $reponse){
                echo'<option value="'.$reponse['id']. '">' . $reponse['id'] .'</option>';
            }*/
            
    // Connexion à la base de données et récupération des id_rep
    $pdo = new PDO('mysql:host=localhost;dbname=traffic-law-tunis', 'root', '');
    $query = "SELECT id FROM reponse";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<option value='" . $row['id'] . "'>" . $row['id'] . "</option>";
    }
    
            ?>
            </select>
            <input type="submit" value="recherche" name="search">
        </form>
        <?php if(isset($list)){?>
            <br>
            <h2>quiz correspondants au reponse selectionné:</h2>
            <ul>
                <?php foreach($list as $quiz){?>
                    <li><?=$quiz['title']?>-<?=$quiz['category']?>-<?=$quiz['difficulty']?><li>
                        <?php }?>
                </ul>
                <?php } ?>
                <div class="answers-section">
                <?php if (isset($reponses) && !empty($reponses)) { ?>
                <?php foreach ($reponses as $reponses): ?>
                    <?php if ($reponses['idrr'] == $quiz['id_rep']): ?>
                        <button 
                            class="btn btn-outline-danger p-3" 
                            onclick="showCorrectAnswer(<?php echo $quiz['id_rep']; ?>,'<?php echo htmlspecialchars($reponses['reponsem']); ?>',  <?php echo $reponses['is_correct']; ?>)">
                            <?php echo htmlspecialchars($reponses['reponsem']); ?>
                        </button>
                        <!--<button class="btn btn-outline-danger p-3" onclick="checkAnswer('correct')">?php echo htmlspecialchars($reponse['reponse_2']); ?>
                        <button class="btn btn-outline-danger p-3" onclick="checkAnswer('correct')">?php echo htmlspecialchars($reponse['reponse_3']); ?>-->
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php } ?>
                </div>

                <!-- Zone pour afficher la bonne réponse -->
            <p id="correct-answer-<?php echo $quiz['id_rep']; ?>" class="correct-answer" style="display: none; color: green; font-weight: bold;">
                Bonne réponse : <?php 
                            if (isset($reponses)) {

                    foreach ($reponses as $reponse) {
                        if ($reponses['idrr'] == $quiz['id_rep'] && $reponses['is_correct'] == 1) {
                             echo htmlspecialchars($reponses['reponsem']);
                        }
                    }
                }
                ?>
                
            </p>
            </div>
        </div>
        
                </body>
 </html>
 </main>
 <script>
    function showCorrectAnswer(quizId,  iscorrect) {
        // Afficher une alerte pour la réponse choisie
        if (iscorrect == 1) {
            alert('Bonne réponse ! ');
        } else {
            alert('Mauvaise réponse ! ❌');
        }

        // Rendre visible la bonne réponse
        const correctAnswerElement = document.getElementById("correct-answer-" + quizId);
        correctAnswerElement.style.display = "block";
    }
</script>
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
                