<?php
require_once '../../controller/eventcontroller.php';
require_once '../../controller/inscriptioncontroller.php';

$controller = new EventController();
$events = $controller->displayAllEvents();

if (isset($_GET['id'])) {
    $event = $controller->displayEvent($_GET['id']);  
    if (!$event) {
        echo "event not found!";
        exit;
    }
} else {
    echo "No event ID specified.";
    exit;
}
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>Topic Listing Contact Page</title>

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
                        
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/templatemo-topic-listing.css" rel="stylesheet">
<!--

TemplateMo 590 topic listing

https://templatemo.com/tm-590-topic-listing

-->
</head>
    
    <body class="topics-listing-page" id="top">

    <main>
        <nav class="navbar navbar-expand-lg">
       <div class="container d-flex justify-content-between align-items-center">
        
        <a class="navbar-brand" href="index.html">
            <img src="path-to-your-logo.png" alt="Logo" class="logo"> 
        </a>

       
        <div class="d-lg-none">
            <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
        </div>

      
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="d-none d-lg-block ms-auto">
                
                <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
            </div>
        </div>
    </div>
</nav>

  <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
    <div class="container">
        <div class="row">

            <div class="col-lg-8 col-12 mx-auto">
         
            
                <h1 class="text-white text-center " style="font-size: 3rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                                Inscription Forum
                </h1>
                
                
            </div>
            

        </div>
    </div>
  </section>
  <section>
  <form  id="eventForm" action="http://localhost/inscriptioncrud/controller/inscriptioncontroller.php?action=create&id=<?= $event['id'] ?>" method="POST" class="form-control p-4 shadow mx-auto" style="max-width: 600px;">
                <div class="mb-3">
                    <label for="firstname" class="form-label"> First Name:</label>
                    <input type="text" id="firstname" name="firstname" class="form-control">
                    <small id="firstnameError" class="text-danger"></small>
                </div>

                <div class="mb-3">
                    <label for="lastname" class="form-label">Last name:</label>
                    <input type="text" id="lastname" name="lastname" class="form-control" >
                    <small id="lastnameError" class="text-danger"></small>
                  
                </div>

             <div class="mb-3">
                <label for="id">Select event:</label>
                <select name="id" id="id">
                <option value="">Select a event</option>
                
                  <?php foreach ($events as $event) { ?>
                <option value="<?php echo $event['id']; ?>"><?php echo $event['name']; ?></option>
            <?php } ?>

                
                 </select>
        
              </div>


                <button type="submit" class="btn btn-danger">Inscription</button>
 </form>
    </section>


    <script>
    document.getElementById('eventForm').onsubmit = function (e) {
        
        e.preventDefault();

      
        const firstname = document.getElementById('firstname').value.trim();
        const lastname = document.getElementById('lastname').value.trim();
    
       

        
        document.getElementById('firstnameError').textContent = '';
        document.getElementById('lastnameError').textContent = '';
        
        

    
        let isValid = true;

        
        if (firstname === '') {
            document.getElementById('firstnameError').textContent = 'first name is required.';
            isValid = false;
        }

        if (lastname === '') {
            document.getElementById('lastnameError').textContent = 'last name is required.';
            isValid = false;
        } 
        
       

        
        

        
        if (isValid) {
            this.submit();
        }
    };
</script>
</main>

    <footer class="site-footer section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-6">
                    <h6 class="site-footer-title mb-3">Resources</h6>
                    <ul class="site-footer-links">
                        <li class="site-footer-link-item">
                            <a href="#" class="site-footer-link">Home</a>
                        </li>
                        <li class="site-footer-link-item">
                            <a href="#" class="site-footer-link">Cours</a>
                        </li>
                        <li class="site-footer-link-item">
                            <a href="#" class="site-footer-link">Quiz</a>
                        </li>
                        <li class="site-footer-link-item">
                            <a href="#" class="site-footer-link">Contact</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                    <h6 class="site-footer-title mb-3">Information</h6>
                    <p class="text-white d-flex mb-1">
                        <a href="tel: 305-240-9671" class="site-footer-link">305-240-9671</a>
                    </p>
                    <p class="text-white d-flex">
                        <a href="mailto:info@company.com" class="site-footer-link">info@company.com</a>
                    </p>
                </div>
                <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Français</button>
                        <ul class="dropdown-menu">
                            <li><button class="dropdown-item" type="button">Arabe</button></li>
                            <li><button class="dropdown-item" type="button">Anglais</button></li>
                        </ul>
                    </div>
                    <p class="copyright-text mt-lg-5 mt-4">Copyright &copy; 2048 Topic Listing Center. All rights reserved.
                    <br><br>Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT FILES -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>


               