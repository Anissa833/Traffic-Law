

<?php
require_once('../../controller/categorycontroller.php');
//require_once('../../controller/inscriptioncontroller.php'); // Include subscription logic

$categoryController = new CategoryController();
//$inscriptionController = new InscriptionController(); // Subscription controller

$categories1 = $categoryController->displayAllCategories();

if (isset($_POST['id_category'])) {
    $categoryId = $_POST['id_category']; 
    $events = $categoryController->AfficheEvents($categoryId);
}
require_once(realpath(dirname(__FILE__) . '/../../controller/coursecontroller.php'));

$controller = new CourseController();

// Fetch all categories for server-side verification (optional)
$categories = $controller->getAllCategories();

// Handle subscription
 /* (isset($_POST['subscribe']) && isset($_POST['id_event'])) {
   $eventId = $_POST['id_event'];

    try {
       $inscriptionController->createInscription($eventId); // Assuming this function handles subscriptions
        echo "<p>Successfully subscribed to event with ID: $eventId</p>";

     header("Location: telechargementinvitation.php?id_event=" . urlencode($eventId));
    } catch (Exception $e) {
        echo "<p>Error subscribing to event: " . $e->getMessage() . "</p>";
    }
}*/
?>  













   
   
   
   
   
   
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>lesson code conduite</title>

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
    
    <body id="top">

        <main>

            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    
                    <a class="navbar-brand" href="index.html">
                        <img src="path-to-your-logo.png" alt="Logo" class="logo"> 
                    </a>
            
                    <div class="d-lg-none ms-auto me-4">
                        <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
                    </div>
            
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
            
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-lg-5 me-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_1">Acceuil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_2">cours</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_3">quiz</a>
                            </li>
                            
                            
                        
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_4">Evènement</a>
                            </li>
                            
                           
                        
                                <a class="nav-link click-scroll" href="#section_5">Contact</a>
                           
                                
                        </ul>
            
                       
                        <div class="d-none d-lg-block">
                            <!--here -->
                            <a href="../../authentication-page/user.php" class="navbar-icon bi-person smoothscroll"></a>
                        </div>
                    </div>
                </div>
            </nav>
            
            

            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-8 col-12 mx-auto">
                            <h1 class="text-white text-center animated-heading" style="font-size: 3rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                                Profitez de nos lessons gratuites!
                            </h1>
                            
                            <h6 class="text-center animated-heading-two" style="font-size: 1.25rem; color: #f1c40f; font-weight: 400; letter-spacing: 1px;">
                                La meilleure plateforme pour réussir votre code de conduite
                            </h6>
                            
                            
                        
                        </div>

                    </div>
                </div>
            </section>


            <section class="col-12">
                <div class="container">
                    <div class="row flex-column justify-content-center">
                        <div class="col-12 mb-4">
                            <div class="custom-block bg-white shadow-lg">
                                <a href="topics-detail.html">
                                    <div class="d-flex flex-column align-items-start">


                                        <div class="w-100 mb-3">
                                            <h5 class="mb-2 text-black text-center" style="font-size: 2rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                                                Qui sommes-nous
                                            </h5>
                                            <p class="text-black text-center" style="font-size: 1.2rem; font-weight: normal; letter-spacing: 1px; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);">
                                                Nous sommes votre école de conduite virtuelle.
                                            </p>
                                        </div>
                                            <img src="images/topics/undraw_Podcast_audience_re_4i5q.png" class="custom-block-image img-fluid" alt="">
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
            
                        <div class="col-12 mb-4">
                            <div class="custom-block custom-block-overlay">
                                <div class="d-flex flex-column h-100">
                                    <img src="images/topics/voiture.png" class="custom-block-image img-fluid" alt="">
            
                                    <div class="custom-block-overlay-text d-flex">
                                        <div>
                                            <p class="text-white">vous etes deja un membre de notre famille, n'hésitez pas à partager votre expérience.....blabla.</p>
                                            <a href="topics-detail.html" class="btn custom-btn mt-2 mt-lg-3">Learn More</a>
                                        </div>
                                    </div>
            
                                    <div class="social-share d-flex">
                                        <p class="text-white me-4">Share:</p>
                                        <ul class="social-icon">
                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-twitter"></a>
                                            </li>
                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-facebook"></a>
                                            </li>
                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-pinterest"></a>
                                            </li>
                                        </ul>
                                        <a href="#" class="custom-icon bi-bookmark ms-auto"></a>
                                    </div>
            
                                    <div class="section-overlay"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            











<!--cours-->
        
        
 < <section class="explore-section section-padding" id="section_2">
           <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Categories</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        h1 {
            text-align: center;
            margin: 20px 0;
            color: #333;
        }

        .categories {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 10px 20px;
            background-color: #fff;
            border-bottom: 1px solid #ddd;
        }

        .categories button {
            padding: 10px 20px;
            background-color: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            font-size: 16px;
            cursor: pointer;
            color: #555;
        }

        .categories button:hover, 
        .categories button.active {
            color: #000;
            border-color: #007BFF;
        }

        .courses {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .course {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            width: 280px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .course:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .course h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #333;
        }

        .course img {
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
        }

        .course button {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .course button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Nos cours</h1>
    <div class="categories">
        <!-- Buttons for categories will be dynamically loaded here -->
    </div>
    <div class="courses">
        <!-- Courses will be dynamically loaded here -->
    </div>

    <script>
        $(document).ready(function () {
            // Function to fetch categories
            function fetchCategories() {
                $.ajax({
                    url: 'fetch_categories.php', // Endpoint to get categories
                    method: 'GET',
                    success: function (data) {
                        const categories = JSON.parse(data);
                        const categoryContainer = $('.categories');
                        categoryContainer.empty(); // Clear previous buttons
                        categories.forEach((category, index) => {
                            categoryContainer.append(
                                `<button data-id="${category.id}" class="${index === 0 ? 'active' : ''}">${category.name}</button>`
                            );
                        });

                        // Attach click event for category buttons
                        $('.categories button').on('click', function () {
                            $('.categories button').removeClass('active');
                            $(this).addClass('active');
                            const categoryId = $(this).data('id');
                            fetchCourses(categoryId); // Fetch courses for the selected category
                        });

                        // Load courses for the first category by default
                        if (categories.length > 0) {
                            fetchCourses(categories[0].id);
                        }
                    },
                    error: function () {
                        alert('Failed to load categories. Please try again later.');
                    }
                });
            }

            // Function to fetch courses by category
            function fetchCourses(categoryId) {
                $.ajax({
                    url: 'fetch_courses.php', // Endpoint to get courses by category
                    method: 'GET',
                    data: { category_id: categoryId },
                    success: function (data) {
                        const courses = JSON.parse(data);
                        const courseContainer = $('.courses');
                        courseContainer.empty(); // Clear previous courses
                        if (courses.length > 0) {
                            courses.forEach(course => {
                                courseContainer.append(`
                                    <div class="course">
                                        <img src="images/topics/undraw_online_ad_re_ol62.png" alt="Course Image">
                                        <h3>${course.name}</h3>
                                        <button>S'inscrire</button>
                                    </div>
                                `);
                            });
                        } else {
                            courseContainer.append('<p>No courses available in this category.</p>');
                        }
                    },
                    error: function () {
                        alert('Failed to load courses. Please try again later.');
                    }
                });
            }

            // Initial fetch for categories
            fetchCategories();
        });
    </script>
</body>
</html>












                <!--<div class="container">
                    <div class="row">

                        <div class="col-12 text-center">
                            <h2 class="mb-2 text-black text-center" style="font-size: 2rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                                Nos cours
                            </h2>
                        </div>

                    </div>
                </div>

                <div class="container-fluid">
                    <div class="row">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="design-tab" data-bs-toggle="tab" data-bs-target="#design-tab-pane" type="button" role="tab" aria-controls="design-tab-pane" aria-selected="true">Categorie 1</button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="marketing-tab" data-bs-toggle="tab" data-bs-target="#marketing-tab-pane" type="button" role="tab" aria-controls="marketing-tab-pane" aria-selected="false">categorie 2</button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="finance-tab" data-bs-toggle="tab" data-bs-target="#finance-tab-pane" type="button" role="tab" aria-controls="finance-tab-pane" aria-selected="false">Categorie 3</button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="music-tab" data-bs-toggle="tab" data-bs-target="#music-tab-pane" type="button" role="tab" aria-controls="music-tab-pane" aria-selected="false">Categorie 4</button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="education-tab" data-bs-toggle="tab" data-bs-target="#education-tab-pane" type="button" role="tab" aria-controls="education-tab-pane" aria-selected="false">Categorie 5</button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="container">
                    <div class="row">

                        <div class="col-12">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="design-tab-pane" role="tabpanel" aria-labelledby="design-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">cours 1</h5>

                                                            <p class="mb-0">Topic Listing Template based on Bootstrap 5</p>
                                                        </div>

                                                        <span class="badge bg-design rounded-pill ms-auto">3</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Podcast_audience_re_4i5q.png" class="custom-block-image img-fluid" alt="">
                                                    <a href="1ercours.html" class="btn custom-btn mt-3 mt-lg-4">s'inscrire</a>
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">cours 2</h5>

                                                                <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-design rounded-pill ms-auto">4</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Podcast_audience_re_4i5q.png" class="custom-block-image img-fluid" alt="">
                                                    <a href="1ercours.html" class="btn custom-btn mt-3 mt-lg-4">s'inscrire</a>
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">cours 3</h5>

                                                                <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-design rounded-pill ms-auto">4</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Podcast_audience_re_4i5q.png" class="custom-block-image img-fluid" alt="">
                                                    <a href="1ercours.html" class="btn custom-btn mt-3 mt-lg-4">s'inscrire</a>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="marketing-tab-pane" role="tabpanel" aria-labelledby="marketing-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                                <div class="custom-block bg-white shadow-lg">
                                                    <a href="topics-detail.html">
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="mb-2">cours 6</h5>

                                                                <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                            </div>

                                                            <span class="badge bg-advertising rounded-pill ms-auto">4</span>
                                                        </div>

                                                        <img src="images/topics/undraw_Podcast_audience_re_4i5q.png" class="custom-block-image img-fluid" alt="">
                                                        <a href="1ercours.html" class="btn custom-btn mt-3 mt-lg-4">s'inscrire</a>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                                <div class="custom-block bg-white shadow-lg">
                                                    <a href="topics-detail.html">
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="mb-2">cours 5</h5>

                                                                <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                            </div>

                                                            <span class="badge bg-advertising rounded-pill ms-auto">3</span>
                                                        </div>

                                                        <img src="images/topics/undraw_Podcast_audience_re_4i5q.png" class="custom-block-image img-fluid" alt="">
                                                        <a href="1ercours.html" class="btn custom-btn mt-3 mt-lg-4">s'inscrire</a>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6 col-12">
                                                <div class="custom-block bg-white shadow-lg">
                                                    <a href="topics-detail.html">
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="mb-2">Viral Tweet</h5>

                                                                <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                            </div>

                                                            <span class="badge bg-advertising rounded-pill ms-auto">50</span>
                                                        </div>

                                                        <img src="" class="custom-block-image img-fluid" alt="">
                                                        <a href="1ercours.html" class="btn custom-btn mt-3 mt-lg-4">s'inscrire</a>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                  </div>

                                <div class="tab-pane fade" id="finance-tab-pane" role="tabpanel" aria-labelledby="finance-tab" tabindex="0">   <div class="row">
                                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Investment</h5>

                                                            <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-finance rounded-pill ms-auto">30</span>
                                                    </div>

                                                    <img src="" class="custom-block-image img-fluid" alt="">
                                                    <a href="1ercours.html" class="btn custom-btn mt-3 mt-lg-4">s'inscrire</a>
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="custom-block custom-block-overlay">
                                                <div class="d-flex flex-column h-100">
                                                    <img src="images/businesswoman-using-tablet-analysis-graph-company-finance-strategy-statistics-success-concept-planning-future-office-room.jpg" class="custom-block-image img-fluid" alt="">

                                                    <div class="custom-block-overlay-text d-flex">
                                                        <div>
                                                            <h5 class="text-white mb-2">Finance</h5>

                                                            <p class="text-white">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sint animi necessitatibus aperiam repudiandae nam omnis</p>

                                                            <a href="topics-detail.html" class="btn custom-btn mt-2 mt-lg-3">Learn More</a>
                                                        </div>

                                                        <span class="badge bg-finance rounded-pill ms-auto">25</span>
                                                    </div>

                                                    <div class="social-share d-flex">
                                                        <p class="text-white me-4">Share:</p>

                                                        <ul class="social-icon">
                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-twitter"></a>
                                                            </li>

                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-facebook"></a>
                                                            </li>

                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-pinterest"></a>
                                                            </li>
                                                        </ul>

                                                        <a href="#" class="custom-icon bi-bookmark ms-auto"></a>
                                                    </div>

                                                    <div class="section-overlay"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="music-tab-pane" role="tabpanel" aria-labelledby="music-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Composing Song</h5>

                                                            <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-music rounded-pill ms-auto">45</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Compose_music_re_wpiw.png" class="custom-block-image img-fluid" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Online Music</h5>

                                                            <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-music rounded-pill ms-auto">45</span>
                                                    </div>

                                                    <img src="images/topics/undraw_happy_music_g6wc.png" class="custom-block-image img-fluid" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Podcast</h5>

                                                            <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-music rounded-pill ms-auto">20</span>
                                                    </div>

                                                    <img src="" class="custom-block-image img-fluid" alt="">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="education-tab-pane" role="tabpanel" aria-labelledby="education-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Graduation</h5>

                                                            <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-education rounded-pill ms-auto">80</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Graduation_re_gthn.png" class="custom-block-image img-fluid" alt="">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="topics-detail.html">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Educator</h5>

                                                            <p class="mb-0">Lorem Ipsum dolor sit amet consectetur</p>
                                                        </div>

                                                        <span class="badge bg-education rounded-pill ms-auto">75</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Educator_re_ju47.png" class="custom-block-image img-fluid" alt="">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                    </div>
                </div>-->
            </section>

                <!--quiz-->






               <!-- <section class="timeline-section section-padding" id="section_3">
                    <div class="section-overlay"></div>
    
                    <div class="container">
                        <div class="row">
    
                            <div class="col-12 text-center">
                                <h2 class="mb-2 text-black text-center" style="font-size: 2rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                                    Quiz
                                </h2>
                            </div>
    
                            <div class="col-lg-10 col-12 mx-auto">
                                <div class="timeline-container">
                                    <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                                        <div class="list-progress">
                                            <div class="inner"></div>
                                        </div>
    
                                        <li>
                                            <h4 class="text-white mb-3">Quiz 1</h4>
    
                                            <p class="text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit. Reiciendis, cumque magnam? Sequi, cupiditate quibusdam alias illum sed esse ad dignissimos libero sunt, quisquam numquam aliquam? Voluptas, accusamus omnis?</p>
    
                                            <div class="icon-holder">
                                              <i class="bi-bookmark"></i>
                                            </div>
                                        </li>
                                        
                                        <li>
                                            <h4 class="text-white mb-3">Quiz 2</h4>
    
                                            <p class="text-white">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sint animi necessitatibus aperiam repudiandae nam omnis est vel quo, nihil repellat quia velit error modi earum similique odit labore. Doloremque, repudiandae?</p>
    
                                            <div class="icon-holder">
                                              <i class="bi-bookmark"></i>
                                            </div>
                                        </li>
    
                                        <li>
                                            <h4 class="text-white mb-3">QuiZ 3</h4>
    
                                            <p class="text-white">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Animi vero quisquam, rem assumenda similique voluptas distinctio, iste est hic eveniet debitis ut ducimus beatae id? Quam culpa deleniti officiis autem?</p>
    
                                            <div class="icon-holder">
                                              <i class="bi-book"></i>
                                            </div>
                                        </li>
                                        <li>
                                            <h4 class="text-white mb-3">Quiz 4</h4>
    
                                            <p class="text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit. Reiciendis, cumque magnam? Sequi, cupiditate quibusdam alias illum sed esse ad dignissimos libero sunt, quisquam numquam aliquam? Voluptas, accusamus omnis?</p>
    
                                            <div class="icon-holder">
                                              <i class="bi-bookmark"></i>
                                            </div>
                                        </li>
                                        
                                        
                                    </ul>
                                </div>
                            </div>
    
                            <div class="col-12 text-center mt-5">
                                <p class="text-white">
                                    Vous voulez vous préparez aux testes théoriques
                                    <a href="#" class="btn custom-btn custom-border-btn ms-3">essayez nos examens blans gratuits </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </section>-->

        <section class="site-footer section-padding" id="section_3">
                         <!--   <div class="col-12 text-center">
                                <h2 class="mb-2 text-black text-center" style="font-size: 2rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                                    Quiz
                                </h2>
                            </div>-
    
                           <!-- <div class="col-lg-10 col-12 mx-auto">
                                <div class="timeline-container">
                                    <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                                        <div class="list-progress">
                                            <div class="inner"></div>
                                        </div>-->
                                        <!DOCTYPE html>
                                        <html>
                                            <head>
                                                <meta charset="utf-8"/>
                                                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                                                <title>examen</title>
                                                <link rel="stylesheet" href="examen.css">
                                            </head>
                                            <head>
                                                <meta charset="utf-8">
                                                <meta name="viewport" content="width=device-width, initial-scale=1">
                                        
                                                <meta name="description" content="">
                                                <meta name="author" content="">
                                        
                                                <title>lesson code conduite</title>
                                        
                                               <!-- CSS FILES-->        
                                                <link rel="preconnect" href="https://fonts.googleapis.com">
                                                
                                                <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                                        
                                                <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
                                                                
                                                <link href="css/bootstrap.min.css" rel="stylesheet">
                                        
                                                <link href="css/bootstrap-icons.css" rel="stylesheet">
                                        
                                                <link href="css/templatemo-topic-listing.css" rel="stylesheet">     
                                        </head>
                                        <body id="top">
                                            <main>
                                            <!---  <nav class="navbar navbar-expand-lg">
                                                    <div class="container">
                                                        
                                                        <a class="navbar-brand" href="index.html">
                                                            <img src="path-to-your-logo.png" alt="Logo" class="logo"> 
                                                        </a>
                                                        <div class="d-lg-none ms-auto me-4">
                                                            <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
                                                        </div>
                                                
                                                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                                            <span class="navbar-toggler-icon"></span>
                                                        </button>
                                                        <div class="collapse navbar-collapse" id="navbarNav">
                                                            <ul class="navbar-nav ms-lg-5 me-lg-auto">
                                                                <li class="nav-item">
                                                                    <a class="nav-link click-scroll" href="#section_1">Acceuil</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link click-scroll" href="#section_2">cours</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link click-scroll" href="#section_3">quiz</a>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <a class="nav-link click-scroll" href="#section_4">Evènement</a>
                                                                </li>
                                                                    <a class="nav-link click-scroll" href="#section_5">Contact</a>  
                                                            </ul>
                                                            <div class="d-none d-lg-block">
                                                                <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </nav>-->
                                           <body> 
                                            <div class="container">
                                            <h1>les examens!!</h1>
                                            <p class="description">Les examens sont chronométrés, avec un temps limite de 30 secondes pour chaque question. Les réponses seront affichées uniquement à la fin de l'examen. </p>
                                            
                                           
                                        </div>
                                        </body>
                                        </html>
                                        
    
                            <div class="col-12 text-center mt-5">
                                <p class="text-black">
                                      les examens standard corriger sont disponible 
                                    <a href="examen1.php" class="btn custom-btn custom-border-btn ms-3"> les examens sont ici</a>
                                </p>
                                <p class="text-black">
                                      les quiz sont triées par difficulty disponible ici
                                    <a href="tri_pardifficulty.php" class="btn custom-btn custom-border-btn ms-3">trieés par difficulty </a>
                                </p>
                                <p class="text-black">
                                    chercher votre quiz par les categories disponible
                                    <a href="search_category.php" class="btn custom-btn custom-border-btn ms-3">chercher par categorie </a>
                                </p>
                                <p style="font-size: 22px;"><b><strong>bon travaille!</strong></b></p>
                            </div>
                        </div>
                    </div>
                </section>









      <!--evenemenst-->

            <section class="faq-section section-padding" id="section_4">
                <div class="container">
                    <div class="row">

                       

                        <div class="clearfix"></div>

                     <!--  <div class="col-lg-5 col-12">
                            <img src="images/faq_graphic.jpg" class="img-fluid" alt="FAQs">
                        </div> 

                        <div class="col-lg-6 col-12 m-auto">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        ??????
                                        </button>
                                    </h2>

                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            blabla. <strong>Y,kds,mldkndfsklbnkb</strong> orem ipsum dolor, sit amet consectetur adipisicing elit. Sint animi necessitatibus ap
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        How to find a topic?
                                    </button>
                                    </h2>

                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            You can search on Google with <strong>keywords</strong> sorem ipsum dolor, sit amet consectetur adipisicing elit. Sint animi necessitatibus ap
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Does it need to paid?
                                    </button>
                                    </h2>

                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Yorem ipsum dolor, sit amet consectetur adipisicing elit. Sint animi necessitatibus ap
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>--> 




 



   <section class="explore-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="mb-2 text-black text-center" style="font-size: 2rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                    Search Events by Category
                </h2>
            </div>
        </div>
    </div>

    <div class="container">
        <form action="index.php" method="POST" class="text-center mb-5">
            <label for="id_category" style="font-size: 1.2rem; font-weight: bold;">Select Category:</label>
            <select name="id_category" id="id_category" class="form-select d-inline-block w-auto">
                <option value="">Select a category</option>
                <?php foreach ($categories1 as $category) { ?>
                    <option value="<?php echo $category['id_category']; ?>"><?php echo htmlspecialchars($category['name_category']); ?></option>
                <?php } ?>
            </select>
            <button type="submit" class="btn btn-danger">Search</button>
        </form>
    </div>

    <div class="container">
        <?php if (!empty($events)) { ?>
            <div class="row">
                <?php foreach ($events as $event) { ?>
                   

                    <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="event-detail.php?id=<?php echo $event['id']; ?>">
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2"><?php echo htmlspecialchars($event['name']); ?></h5>
                                                            <h3 class="mb-2"><?php echo htmlspecialchars($event['date']); ?></h3>
                                                            <p class="mb-0"><?php echo htmlspecialchars($event['location']); ?></p>
                                                            <p class="mb-0"><?php echo htmlspecialchars($event['description']); ?></p>
                                                            <p class="mb-0"><?php echo htmlspecialchars($event['nombre_disponible']); ?></p>
                                                        </div>
                                                    </div>
                                                

                                               <!--<form action="index.php" method="POST" style="margin-top: 10px;">
                                              <input type="hidden" name="id_event" value="<?php echo $event['id']; ?>">
                                               <button type="submit" name="subscribe" class="btn custom-btn mt-3 mt-lg-4">Subscribe</button>-->
                                               <?php if ($event['nombre_disponible'] ==$event['nombre_maximal'] ): ?>
                                                   <button disabled>Sold Out</button>
                                                      <?php else: ?>
                                               <a href="inscriptionform.php?id=<?= $event['id'] ?>" class="btn btn-danger">Subscribe</a>
                                                    <?php endif; ?>
                                               
                                                
       




                                            </div>
                     </div>








                <?php } ?>
            </div>
        <?php } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') { ?>
            <div class="text-center">
                <p class="text-muted">No events found for this category.</p>
            </div>
        <?php } ?>
    </div>
</section>



 


















        <section class="faq-section section-padding" id="section_5">
            <div class="container">
                <div class="row flex-column">
                    <div class="col-12 text-center mb-4">
                        <div class="col-12 text-center mb-4">
                            <h2 class="mb-5" style="font-family: 'Poppins', sans-serif; font-weight: 700; color: #000000; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.15); letter-spacing: 1.5px; border-bottom: 2px solid #000000; display: inline-block; padding-bottom: 8px;">Get in touch</h2>
                        </div>
                        
                      
                    </div>

                    <div class="row flex-column justify-content-center">
                        <div class="col-12 mb-4">
                            <div class="custom-block bg-white shadow-lg">
                                <a href="topics-detail.html">
                                    <div class="d-flex flex-column align-items-start">
                                        <div class="w-100 mb-3">
                                            <h5 class="mb-2 text-black text-center" style="font-size: 2rem; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">
                                                Forum
                                            </h5>
                                            <p class="text-black text-center" style="font-size: 1.2rem; font-weight: normal; letter-spacing: 1px; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);">
                                                Utilisez notre forum...
                                            </p>
                                        </div>
                                        <img src="images/topics/undraw_Podcast_audience_re_4i5q.png" class="custom-block-image img-fluid" alt="">
                    
                                        <!-- Centered Button -->
                                        <div class="d-flex justify-content-center w-100 mt-3 mt-lg-4">
                                            <a href="Forum.html" class="btn custom-btn" style="background-color: #cf2e2e; color: white; padding: 12px 20px; font-size: 1.2rem; border-radius: 5px;">
                                                Commencez
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    
                    


                
                    
                  

                
                 

                    <div class="col-12 mb-4">
                        <iframe class="google-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2595.065641062665!2d-122.4230416990949!3d37.80335401520422!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80858127459fabad%3A0x808ba520e5e9edb7!2sFrancisco%20Park!5e1!3m2!1sen!2sth!4v1684340239744!5m2!1sen!2sth" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
        
                    <div class="col-12 mb-3">
                        <h4 class="mb-3">Office</h4>
                        <p>Rue Mohamed 5, Ariana, Tunisia</p>
                        <hr>
                        <p class="d-flex align-items-center mb-1">
                            <span class="me-2">Phone</span>
                            <a href="tel:305-240-9671" class="site-footer-link">305-240-9671</a>
                        </p>
                        <p class="d-flex align-items-center">
                            <span class="me-2">Email</span>
                            <a href="mailto:info@company.com" class="site-footer-link">info@company.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
            
        </main>

<footer class="site-footer section-padding">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-12 mb-4 pb-2">
                        <a class="navbar-brand mb-2" href="index.html">
                            <i class="bi-back"></i>
                            
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <h6 class="site-footer-title mb-3">Resources</h6>

                        <ul class="site-footer-links">
                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Acceuil</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">cours</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">quiz</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="#" class="site-footer-link">Contact</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                        <h6 class="site-footer-title mb-3">Information</h6>

                        <p class="text-white d-flex mb-1">
                            <a href="tel: 305-240-9671" class="site-footer-link">
                                305-240-9671
                            </a>
                        </p>

                        <p class="text-white d-flex">
                            <a href="mailto:info@company.com" class="site-footer-link">
                                info@company.com
                            </a>
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Français</button>

                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item" type="button">Arabe</button></li>

                                <li><button class="dropdown-item" type="button">Anglais</button></li>

                                
                            </ul>
                        </div>

                        <p class="copyright-text mt-lg-5 mt-4">Copyright © 2048 Topic Listing Center. All rights reserved.
                        <br><br>Design: <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
                        
                    </div>

                </div>
            </div>
        </footer>


        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/click-scroll.js"></script>
        <script src="js/custom.js"></script>

    </body>
</html>
