<?php
include 'connection.php';
session_start();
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

        header("Location: view_page.php");
        exit;
}
/*=================== update=====================
if(isset($_POST['add_to_cart'])){
    $product_id = $_POST['product_id'];
    $product_quantity = $_POST['product_quantity'];

    $update_stmt = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?") or  die("prepare failed: ".$conn->error);
    $update_stmt->bind_param('ii',$product_quantity,$product_id );
    if($update_stmt->execute()){
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Product Updated sucessfully!';
        header("Location: view_page.php");
        exit;
        }
}*/
//---------------------adding product to cart------------------------------------//
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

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

    header("Location: view_page.php");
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

 
    <title>view page</title>
</head>
<body>
        <?php  include 'header.php'  ?>
        <div class="banner">
            <div class="detail">
                <h1>Product Details</h1>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Neque, quibusdam, deserunt  absolute,adipisicing elit. Neque, quibusdam, deserunt  absolute.</p>
                <a href="shop.php"><span> back to</span>shop</a>
            </div>
        </div>
        
            <!-- --------------------shop with us---------------------------- -->
 <section class="View_page" id="shop">



     <?php
     if(isset($_GET['pid'])){
        $pid = $_GET['pid'];
         $select_product = $conn->prepare("SELECT * FROM `products` WHERE  id = ?  ") or die("prepare failed: ".$conn->error);
         $select_product->bind_param('i', $pid);
        $select_product->execute();
        $result = $select_product->get_result();
        if($result->num_rows>0){
            while($fetch_products = mysqli_fetch_assoc($result)){
                
    
    ?>
      <h2 class="title">Shop Now Best Deals</h2>
    <form  method="post" action="shop.php#shop" >

      <img src="img/<?php echo $fetch_products['image'];?>" alt="">
      <div class="detail">
            <div class="price"><?php echo $fetch_products['price'];?> XAF</div>
            <div class="name"><?php echo $fetch_products['name'];?></div>
            <div class="detail"><?php echo $fetch_products['product_detail'];?></div>
            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id'];?>">
            <input type="hidden"  name="product_name" value="<?php echo $fetch_products['name'];?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_products['price'];?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_products['image'];?>">
            <div class="icon"> 
                <input type="number" name="product_quantity" value="1" min="0" class="quantity">
                <button type="submit" name="add_to_wishlist" class="bi bi-heart" ></button>
                <button type="submit" name="add_to_cart" class="bi bi-cart"></button>
            </div>
             <button type="submit" name="" class="btn" id="btn1"><a href="shop.php" >Back</a></button>
      </div>
    </form>
<?php
         }
        }
     }
?>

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