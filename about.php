<?php
include 'connection.php';
session_start();
$user_id = $_SESSION['user_name'];

if(!isset($user_id)){
    header('location:login.php');
}

if(isset($_POST['logout'])){
    session_destroy();
    header('location:login.php');
}

     // Get the logged-in user's ID
    $user_id = $_SESSION['user_id'];

?>


</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- --------------------Bootstrap Icons CSS---------------------------- -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="js/bootstrap.bundle.min.js"></script>
     <!-- --------------------Bootstrap CSS Link---------------------------- -->
        <link rel="stylesheet" href="css/main.css">

 
    <title>index page</title>
</head>
<body>
        <?php  include 'header.php'  ?>
        <div class="banner">
            <div class="detail">
                <h1>about us</h1>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Neque, quibusdam, deserunt  absolute,  adipisicing elit. Neque, quibusdam, deserunt  absolute.</p>
                <a href="index.php">home</a><span> about us</span>
            </div>
        </div>
        <div class="line"></div>
            <!-- --------------------about us---------------------------- -->
             <div class="about-us">
                <div class="row">
                    <div class="box">
                        <div class="title">
                            <span>ABOUT OUR ONLINE STORE</span>
                            <h1>Hello, with 2 years of experience</h1>
                        </div>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Praesentium minus explicabo quaerat id aliquid magnam eos totam dolorum corrupti culpa! Quaerat, similique debitis facilis delectus libero ipsa doloremque nesciunt ea?</p>
                    </div>
                    <div class="img-box">
                        <img src="img/whatpm.png" alt="">
                    </div>
                </div>
             </div>
             
                <!-- --------------------features---------------------------- -->
                  <div class="line4"></div>
                  <div class="features"> 
                    <div class="title">
                        <h1>Complete Customer Ideas</h1>
                        <span>best features</span>
                    </div>
                    <div class="row">
                        <div class="box">
                            <img src="img/admi.png" alt="">
                            <h4>24 X 7</h4>
                            <p>Online support 27/7</p>
                        </div>
                        <div class="box">
                            <img src="img/admi.png" alt="">
                            <h4>Money Back Guarantee</h4>
                            <p>100% secure payment</p>
                        </div>
                        <div class="box">
                            <img src="img/admi.png" alt="">
                            <h4>2 Special Gift Card</h4>
                            <p>Give The Perfect Gift</p>
                        </div>
                        <div class="box">
                            <img src="img/admi.png" alt="">
                            <h4>Worldwide shipping</h4>
                            <p>On Order Over 800 XAF</p>
                        </div>
                    </div>
                  </div>
                  <div class="line3"></div>
                  <!---------------------------team section------------------------>
                    <div class="team">
                        <div class="title">
                            <h1>Our Workable Team</h1>
                            <span>best team</span>
                        </div>

                        <div class="row">
                            <div class="box">
                            <img src="img/admin.png" alt="">
                            <div class="detail">
                                <span>Finance Manager</span>
                                <h4>Eddy Wills</h4>
                                <div class="icons">
                                <i class="bi bi-instagram"></i>
                                <i class="bi bi-youtube"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-behance"></i>
                                <i class="bi bi-whatsapp"></i>
                                </div>
                            </div>
                        </div>

                        <div class="box">
                            <img src="img/admin.png" alt="">
                            <div class="detail">
                                <span>Finance Manager</span>
                                <h4>Eddy Wills</h4>
                                <div class="icons">
                                <i class="bi bi-instagram"></i>
                                <i class="bi bi-youtube"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-behance"></i>
                                <i class="bi bi-whatsapp"></i>
                                </div>
                            </div>
                        </div>

                        <div class="box">
                            <img src="img/admin.png" alt="">
                            <div class="detail">
                                <span>Finance Manager</span>
                                <h4>Eddy Wills</h4>
                                <div class="icons">
                                <i class="bi bi-instagram"></i>
                                <i class="bi bi-youtube"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-behance"></i>
                                <i class="bi bi-whatsapp"></i>
                                </div>
                            </div>
                        </div>

                        <div class="box">
                            <img src="img/admin.png" alt="">
                            <div class="detail">
                                <span>Finance Manager</span>
                                <h4>Eddy Wills</h4>
                                <div class="icons">
                                <i class="bi bi-instagram"></i>
                                <i class="bi bi-youtube"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-behance"></i>
                                <i class="bi bi-whatsapp"></i>
                                </div>
                           </div>
                        </div>
                        <div class="box">
                            <img src="img/admin.png" alt="">
                            <div class="detail">
                                <span>Finance Manager</span>
                                <h4>Eddy Wills</h4>
                                <div class="icons">
                                <i class="bi bi-instagram"></i>
                                <i class="bi bi-youtube"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-behance"></i>
                                <i class="bi bi-whatsapp"></i>
                                </div>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="line2"></div>
                <div class="idea">
                    <div class="title">
                        <h1>We And Our Clients Are Happy To Copperate With Our Company</h1>
                        <span>our features</span>
                    </div>
                    <div class="row">
                        <div class="box">
                            <i class="bi bi-stack"></i>
                            <div class="detail"></div>
                            <h2>What We ReallyDo</h2>
                            <p>Lorem ipsum dolor sit amet consectetur soluta quod libero maiores praesentium expedita, nam quo! Modi quas nesciunt asperiores voluptate a!</p>
                        </div>
                        <div class="box">
                            <i class="bi bi-grid-1x2-fill"></i>
                            <div class="detail"></div>
                            <h2>History of Beginning</h2>
                            <p>Lorem ipsum dolor sit amet consectetur soluta quod libero maiores praesentium expedita, nam quo! Modi quas nesciunt asperiores voluptate a!</p>
                        </div>
                        <div class="box">
                            <i class="bi bi-tropical-storm"></i>
                            <div class="detail"></div>
                            <h2>Our Vision</h2>
                            <p>Lorem ipsum dolor sit amet consectetur soluta quod libero maiores praesentium expedita, nam quo! Modi quas nesciunt asperiores voluptate a!</p>
                        </div>
                    </div>
                </div>

            <div class="line2"></div>

        <?php  include 'footer.php' ?>

        <script type="text/javascript" src="js/script2.js"></script>
        <!--------------------------sweet alert-------------------------->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>
</html>