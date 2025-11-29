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

//---------------------adding product to wishlist------------------------------------//
if (isset($_POST['add_to_wishlist'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $user_id = $_SESSION['user_id'];

    $wishlist_number = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
    $wishlist_number->bind_param('si', $product_name, $user_id);
    $wishlist_number->execute();
    $wish = $wishlist_number->get_result();

    $cart_num = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $cart_num->bind_param('si', $product_name, $user_id);
    $cart_num->execute();
    $cart = $cart_num->get_result();

    if ($wish->num_rows > 0) {
        $_SESSION['toast_icon'] = 'info';
        $_SESSION['toast_message'] = 'Product already in wishlist';
    } elseif ($cart->num_rows > 0) {
        $_SESSION['toast_icon'] = 'warning';
        $_SESSION['toast_message'] = 'Product already in cart';
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO `wishlist` (user_id, pid, name, price, image) VALUES (?, ?, ?, ?, ?)");
        $insert_stmt->bind_param('iisss', $user_id, $product_id, $product_name, $product_price, $product_image);
        $insert_stmt->execute();
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Added to wishlist!';
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

//---------------------adding product to cart------------------------------------//
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];
    $user_id = $_SESSION['user_id'];

    $cart_num = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $cart_num->bind_param('si', $product_name, $user_id);
    $cart_num->execute();
    $cart = $cart_num->get_result();

    if ($cart->num_rows > 0) {
        $_SESSION['toast_icon'] = 'warning';
        $_SESSION['toast_message'] = 'Product already in cart';
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO `cart` (user_id, pid, name, price, image, quantity) VALUES (?, ?, ?, ?, ?,?)");
        $insert_stmt->bind_param('iissds', $user_id, $product_id, $product_name, $product_price,$product_quantity, $product_image);
        $insert_stmt->execute();
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Added to cart!';
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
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
     <!-- ---------------------slick slider CSS ---------------------------->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
 
    <title>index page</title>
</head>
<body>
        <?php  include 'header.php'  ?>
         <!----------------------------- home slider -------------------------------->
 <div class="hero-slider">
    <div class="slides-container">

        <div class="slider-item">
            <img src="img/tcm.jpg" alt="" class="img">
            <div class="slider-caption">
                <span>Amazing Books</span>
                <h1>Fantasy Books</h1>
                <p>Discover epic worlds, magical creatures, and unforgettable adventures.</p>
                <a href="shop.php" class="btn">Shop Now</a>
            </div>
        </div>

        <div class="slider-item">
            <img src="img/tetw.jpg" alt="" class="img">
            <div class="slider-caption">
                <span>Top Collections</span>
                <h1>Adventure Books</h1>
                <p>Get lost in gripping stories that push imagination to the limit.</p>
                <a href="shop.php" class="btn">Shop Now</a>
            </div>
        </div>

    </div>

    <div class="controls">
        <i class="bi bi-chevron-left prev"></i>
        <i class="bi bi-chevron-right next"></i>
    </div>
</div>

         <div class="lin"></div>
         <div class="services">
            <div class="row">
                <div class="box">
                    <img src="img/search1.png" alt="">
                    <div>
                        <h1>Free Reliable Shipping </h1> 
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, reprehenderit blanditiis? Fugiat </p>
                    </div>
                </div>
                <div class="box">
                    <img src="img/sea2.png" alt="">
                    <div>
                        <h1>Money Back & Guarantee</h1>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, reprehenderit blanditiis? Fugiat </p>
                    </div>
                </div>
                <div class="box">
                    <img src="img/search.png" alt="">
                    <div>
                        <h1>Online support 24/7</h1>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, reprehenderit blanditiis? Fugiat </p>
                    </div>
                </div>
            </div>
         </div>
         <div class="lin"></div>
         <div class="story">
            <div class="row">
                 <div class="box">
                 <img src="img/hujh.jfif" alt="">
                </div>
                <div class="box">
                    <span>Our Story</span>
                    <h1>New and easy ways of shopping from home</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam qui provident consectetur ipsa quaerat doloremque, illum repellat vero aliquam sint debitis facilis, architecto voluptas voluptates libero eaque quos odio voluptatibus.</p>
                    <a href="shop.php" class="btn">shop now</a>
                </div>

            </div>
         </div>
         <div class="lin"></div>
         <!------------testimonial-------->
         <div class="testimonial-fluid">
            <div class="title">What Our Customers Say's</div>
            <div class="testimonial-slider">
                <div class="testimonial-item">
                    <img src="img/admin.png" alt="">
                    <div class="testimonial-caption">
                        <span>Test The Quality Of Our Services</span>
                        <h1> Fast Realiable Shipping</h1>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Provident ea tempora, blanditiis repudiandae laudantium quos, animi deserunt assumenda praesentium vero aliquid voluptates illo  quae ducimus officia?</p>
                    </div>
                </div>
                <div class="testimonial-item">
                    <img src="img/admi.png" alt="">
                    <div class="testimonial-caption">
                        <span>Test The Qualitu Of Service</span>
                        <h1> Fast Realiable Shipping</h1>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Provident ea tempora, blanditiis repudiandae laudantium quos, animi deserunt assumenda praesentium vero aliquid voluptates illo  quae ducimus officia?</p>
                    </div>
                </div>
                <div class="testimonial-item">
                    <img src="img/adminpn.png" alt="">
                    <div class="testimonial-caption">
                        <span>Test The Qualitu Of Service</span>
                        <h1> Fast Realiable Shipping</h1>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Provident ea tempora, blanditiis repudiandae laudantium quos, animi deserunt assumenda praesentium vero aliquid voluptates illo  quae ducimus officia?</p>
                    </div>
                </div>
            </div>
            <div class="controls">
                <i class="bi bi-chevron-left prev1"></i>
                <i class="bi bi-chevron-right next1"></i>
            </div>
         </div>
         
         <!------------discover section-------->
         <div class="line2"></div>
         <div class="discover">
            <div class="detail">
                <h1 class="title">New Available Books</h1>
                <span>Buy Now And Save 30% Off!</span>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quis esse qui magnam impedit eos rem hic ullam, neque inventore, placeat perferendis. Aperiam magni totam molestiae quas vero iusto? Officia, assumenda.</p>
                <a href="shop.php" class="btn">discover now</a>
            </div>
            <div class="img-box">
                <img src="img/3.jpg" alt="">
            </div>
         </div>
          <div class="line"></div>
         <?php  include 'homeshop.php'?>
         
        <!---div class="newslatter">
            <h1 class="title">Join our Comunity To Newslatter</h1>
            <p>Lorem ipsum dolor  libero animi velit optio? Vel distinctio animi repudiandae excepturi fugiat deserunt delectus officiis!</p>
           <div class="box">
             <input type="text" name="" placeholder="your Email Address....">
            <button class="btn">subscribe now</button>
           </div>
        </div--->
               <div class="address">
            <h1 class="title">our contact</h1>
            <div class="row">
                <div class="box">
                    <i class="bi bi-map-fill"></i>
                    <div>
                        <h4>address</h4>
                        <p>Douala Cameroun Bonamoussadi santa luccia</p>
                    </div>
                </div>
                <div class="box">
                    <i class="bi bi-telephone-fill"></i>
                    <div>
                        <h4>phone number</h4>
                        <p>+237 694902309/ +237 677329809</p>
                    </div>
                </div>
                <div class="box">
                    <i class="bi bi-envelope-fill"></i>
                    <div>
                        <h4>email</h4>
                        <p>bookstore@gmail.com</p>
                    </div>
                </div>
            </div>
         </div>
        <?php  include 'footer.php' ?>

        <script  src="https://cdn.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
        <script type="text/javascript" src="js/script2.js"></script>
        <!--------------------------sweet alert-------------------------->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            <?php if (isset($_SESSION['toast_message'])): ?>
            Swal.fire({
            toast: true,
            icon: '<?php echo $_SESSION['toast_icon']; ?>',
            title: '<?php echo $_SESSION['toast_message']; ?>',
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
            });
            <?php unset($_SESSION['toast_icon'], $_SESSION['toast_message']); ?>
            <?php endif; ?>
        </script>
        <script>
            let index = 0;
            const slides = document.querySelectorAll('.slider-item');
            const slideContainer = document.querySelector('.slides-container');
            const review = document.querySelectorAll('.testimonial-item');
            const reviewContainer = document.querySelector('.testimonial-slider');

            function showSlide(i) {
                index = (i + slides.length) % slides.length;
                slideContainer.style.transform = `translateX(-${index * 100}%)`;
                t_index = (i + review.length) % review.length;
                reviewContainer.style.transform = `translateX(-${index * 100}%)`;
            }

            document.querySelector('.next').onclick = () => showSlide(index + 1);
            document.querySelector('.prev').onclick = () => showSlide(index - 1);
            document.querySelector('.next1').onclick = () => showSlide(t_index + 1);
            document.querySelector('.prev1').onclick = () => showSlide(t_index - 1);

            /* Auto slide every 10 seconds */
            setInterval(() => {
                showSlide(index + 1);
                showSlide(t_index + 1);
            }, 10000);
        </script>


</body>
</html>