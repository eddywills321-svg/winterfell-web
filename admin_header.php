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
    <link rel="stylesheet" href="css\style.css">
    <title>admin header</title>
</head>
<body>
<header>
    <div class="header">
        <div class="flex">
            <a href="admin_pannel.php" id="logo"><img src="img/logo.jpg" alt="" ><span></span><span id="me">TERRE NOIR ÉDITIONS</span></a>
            <nav class="navbar">
                <a href="admin_pannel.php">home</a>
                <div class="dropdown">
                    <a href="admin_product.php" class="dropdown-btn">products▼</a>
                    <div class="dropdown-menu">
                        <a href="admin_product.php">All Categories</a>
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
                <a href="admin_order.php">orders</a>
                <a href="admin_user.php">users</a>
                <a href="admin_message.php">messages</a>
            </nav>
            <div class="icons">
                <i class="bi bi-person" id="user-btn"></i>
                <i class="bi bi-list" id="menu-btn"></i>
            </div>
            
            <div class="user-box">
                <p>username : <span><?php echo $_SESSION['admin_name']; ?></span></p>
                <p>email : <span><?php echo $_SESSION['admin_email']; ?></span></p>
                <form action="" method="post">
                    <button type="submit" name="logout" class="logout-btn">log out</button>
                </form>
            </div>
        </div>
    </div>
</header>
<div class="banner">
    <div class="detail">
        <h1>admin dashboard</h1>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Neque, quibusdam, deserunt  ab.</p>
    </div>
</div>
<div class="lin"></div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/script.js"></script>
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