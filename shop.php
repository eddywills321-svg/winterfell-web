<?php
include 'connection.php';
session_start();
$user_id = $_SESSION['user_name'];
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];


if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
}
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

    

    if ($wish->num_rows > 0) {
        $_SESSION['toast_icon'] = 'info';
        $_SESSION['toast_message'] = 'Product already in wishlist';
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
        $insert_stmt = $conn->prepare("INSERT INTO `cart` (user_id, pid, name, price,quantity, image) VALUES (?, ?, ?, ?, ?,?)");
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

 
    <title>index page</title>
</head>
<body>
        <?php  include 'header.php'  ?>
        <div class="banner">
            <div class="detail">
                <h1>Our Shop</h1>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Neque, quibusdam, deserunt  absolute,adipisicing elit. Neque, quibusdam, deserunt  absolute.</p>
                <a href="index.php">home</a><span> about us</span>
            </div>
        </div>
        <div class="lin"></div>
            <!-- --------------------shop with us---------------------------- -->
 <section class="shop" id="shop">
  <h2 class="title">Shop Now Best Deals</h2>

  <div class="box-container" >
    <?php
      $select_product = $conn->prepare("SELECT * FROM `products`") or die("prepare failed: ".$conn->error);
      $select_product->execute();
      $result = $select_product->get_result();

      if($result->num_rows > 0){
          while($fetch_products = mysqli_fetch_assoc($result)){
    ?>
    <form class="box" method="post" action="shop.php#shop" >
      <div class="img-container">
        <img src="img/<?php echo $fetch_products['image'];?>" alt="">
        <div class="price"><?php echo $fetch_products['price'];?> XAF</div>
      </div>
      <div class="name"><?php echo $fetch_products['name'];?></div>

      <input type="hidden" name="product_id" value="<?php echo $fetch_products['id'];?>">
      <input type="hidden" name="product_name" value="<?php echo $fetch_products['name'];?>">
      <input type="hidden" name="product_price" value="<?php echo $fetch_products['price'];?>">
      <input type="hidden" name="product_quantity" value="1">
           <input type="hidden" name="product_image" value="<?php echo $fetch_products['image'];?>">

      <div class="icon">
        <a href="view_page.php?pid=<?php echo $fetch_products['id'];?>" class="bi bi-eye-fill"></a>
        <button type="submit" name="add_to_wishlist" class="bi bi-heart" ></button>
        <button type="submit" name="add_to_cart" class="bi bi-cart"></button>
      </div>
    </form>
    <?php
        }
      }
    ?>
  </div>
</section>
            <div class="line2"></div>

        <?php  include 'footer.php' ?>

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
            timer: 3000,
            timerProgressBar: true
            });
            <?php unset($_SESSION['toast_icon'], $_SESSION['toast_message']); ?>
            <?php endif; ?>
        </script>
</body>
</html>