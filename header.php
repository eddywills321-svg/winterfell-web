<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- bootstrap link--->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="js/bootstrap.bundle.min.js"></script>
    <title>admin header</title>
</head>
<body>
<header>
    <div class="header">
        <div class="flex">
            <a href="admin_pannel.php" id="logo"><img src="img/logo.jpg" alt="" ><span id="me">TERRE NOIR ÉDITIONS</span></a>
            <nav class="navbar">
                <a href="index.php">home</a>
                <a href="about.php">about us</a>
                <div class="dropdown">
                    <a href="#" class="dropdown-btn">shop ▼</a>
                    <div class="dropdown-menu">
                        <a href="shop.php">All Categories</a>
                        <div class="sub-dropdown">
                            <a href="#" class="sub-btn">Book Genre ▶</a>

                            <div class="sub-menu">
                                <a href="#">Fiction</a>
                                <a href="#">Fantasy</a>
                                <a href="#">Bible</a>
                                <a href="#">Text Books</a>
                                <a href="#">Exercise Books</a>
                                <a href="#">Romance</a>
                                <a href="#">Sci-Fi</a>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="order.php">order</a>
            </nav>
<div class="icons">
    <i class="bi bi-person" id="user-btn"></i>

    <?php
        
        $user_id = $_SESSION['user_id']; 

        // Wishlist count
        $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
        $select_wishlist->bind_param('i', $user_id);
        $select_wishlist->execute();
        $select_wishlist->store_result();
        $wishlist_num_rows = $select_wishlist->num_rows;
    ?>
    <a href="wishlist.php" class="pop">
        <i class="bi bi-heart"></i>
        <?php if ($wishlist_num_rows > 0): ?>
            <sup><?php echo $wishlist_num_rows; ?></sup>
        <?php endif; ?>
    </a>

    <?php
        // Cart count
        $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
        $select_cart->bind_param('i', $user_id);
        $select_cart->execute();
        $select_cart->store_result();
        $cart_num_rows = $select_cart->num_rows;
    ?>
    <a href="cart.php" class="pop">
        <i class="bi bi-cart"></i>
        <?php if ($cart_num_rows > 0): ?>
            <sup><?php echo $cart_num_rows; ?></sup>
        <?php endif; ?>
    </a>

    <i class="bi bi-list" id="menu-btn"></i>
</div>

            <div class="user-box">
                <p>username : <span><?php echo $_SESSION['user_name']; ?></span></p>
                <p>email : <span><?php echo $_SESSION['user_email']; ?></span></p>
                <form action="" method="post">
                    <button type="submit" name="logout" class="logout-btn">log out</button>
                </form>
            </div>
        </div>
    </div>


</header>
<div class="side-nav-overlay" id="overlay"></div>

<div class="side-nav" id="side-nav">
    <nav class="navbar">
        <a href="index.php">home</a>
        <a href="about.php">about us</a>

        <div class="dropdown" id="drop" >
            <a href="#" class="dropdown-btn">shop ▼</a>
            <div class="dropdown-menu">
                <a href="shop.php" >All Categories</a>
                <div class="sub-dropdown">
                    <a href="#" class="sub-btn">Book Genre ▶</a>
                    <div class="sub-menu scrollable" >
                        <a href="#">Fiction</a>
                        <a href="#">Fantasy</a>
                        <a href="#">Bible</a>
                        <a href="#">Text Books</a>
                        <a href="#">Exercise Books</a>
                        <a href="#">Romance</a>
                        <a href="#">Sci-Fi</a>
                    </div>
                </div>
            </div>
        </div>

        <a href="order.php">order</a>
    </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const menuBtn = document.querySelector("#menu-btn");
const sideNav = document.querySelector("#side-nav");
const overlay = document.querySelector("#overlay");

// Toggle side nav
menuBtn.onclick = () => {
    sideNav.classList.add("active");
    overlay.classList.add("active");
};

// Close on overlay click
overlay.onclick = () => {
    sideNav.classList.remove("active");
    overlay.classList.remove("active");
};

// Toggle dropdown menus
document.querySelectorAll('.dropdown-btn').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    const menu = this.nextElementSibling; // the dropdown-menu right after the button
    menu.classList.toggle('show');
  });
});

// Toggle sub-dropdown menus
document.querySelectorAll('.sub-btn').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    const subMenu = this.nextElementSibling; // the sub-menu right after the button
    subMenu.classList.toggle('show');
  });
});


</script>

</body>
</html>