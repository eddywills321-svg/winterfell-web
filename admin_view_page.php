<?php
include 'connection.php';
session_start();
// Ensure user is logged in
session_start();
$admin_id = $_SESSION['admin_name'];

if(!isset($admin_id)){
    header('location:login.php');
}


if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
}


//update product
if(isset($_POST['update_product'])){
    $update_id = $_POST['update_id'];
    $update_name = $_POST['update_name'];
    $update_price = $_POST['update_price'];
    $update_genre = $_POST['update_genre'];
    $update_status = $_POST['update_status'];
    $update_detail = $_POST['update_detail'];
    $update_image = $_FILES['update_image']['name'];
    $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
    $update_image_folder = '../img/'.$update_image;

    $update_query = $conn->prepare("UPDATE `products` SET  name= ?, price= ?,product_genre=?, product_status=?, product_detail=?, image=? WHERE id = ? ");
    if(!$update_query){
        die('prepare failed (check table): '.$conn->error);
    }

    $update_query->bind_param('ssssssi',$update_name,$update_price,$update_genre,$update_status,$update_detail,$update_image,$update_id);

    if($update_query->execute()){
        move_uploaded_file($update_image_tmp_name,$update_image_folder);
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Product Updated Successfully!';
        header('location:admin_product.php');
        exit;
    }else{
        echo"failed to update product: ".$conn->error;
    }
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

    header("Location: admin_view_page.php");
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
    <form  method="post" action="admin_product.php#shop" >

      <img src="img/<?php echo $fetch_products['image'];?>" alt="">
      <div class="detail">
            <div class="price"><?php echo $fetch_products['price'];?> XAF</div>
            <div class="name"><?php echo $fetch_products['name'];?></div>
            <div class="detail"><?php echo $fetch_products['product_detail'];?></div>
            <div class="product_genre">Genre: <?php echo $fetch_products['product_genre'];?></div>
            <div class="product_status">Status: <?php echo $fetch_products['product_status'];?></div>
            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id'];?>">
            <input type="hidden"  name="product_name" value="<?php echo $fetch_products['name'];?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_products['price'];?>">
            <input type="hidden" name="product_genre" value="<?php echo $fetch_products['product_genre'];?>">
            <input type="hidden" name="product_status" value="<?php echo $fetch_products['product_status'];?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_products['image'];?>">
            <!--div class="icon"> 
                <input type="number" name="product_quantity" value="1" min="0" class="quantity">
                <button type="submit" name="add_to_wishlist" class="bi bi-heart" ></button>
                <button type="submit" name="add_to_cart" class="bi bi-cart"></button>
            </div-->
             <button type="submit" name="" class="btn" id="btn1"><a href="shop.php" >Back</a></button>
             <span><button type="submit" name="" class="btn" id="btn1"><a href="admin_view_page.php?edit=<?php echo $fetch_products['id']; ?>" >update</a></button>
             </span>
      </div>
    </form>
<?php
         }
        }
     }
?>

</section>
            <div class="line2"></div>
              <section class="ucontainer">

             <?php 
             if(isset($_GET['edit'])){
                $edit_id = $_GET['edit'];
                $edit_query = $conn->prepare("SELECT * FROM `products` WHERE id = ? ");
                if(!$edit_id){
                      die("prepaire failed (check table): ".$conn->error);
                }
                $edit_query->bind_param("i", $edit_id);
                $edit_query->execute();
                $result = $edit_query->get_result();
                
                if($result->num_rows>0){
                    while($fetch_edit = mysqli_fetch_assoc($result)){
                        
                    

             ?>
                <form action="" method="post" enctype="multipart/form-data" class="edit-form">

                    <!-- Product Image -->
                    <div class="form-group img-holder">
                        <img src="../book/<?php echo $fetch_edit['image']; ?>" alt="">
                    </div>

                    <input type="hidden" name="update_id" value="<?php echo $fetch_edit['id']; ?>">

                    <!-- Product Name -->
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="update_name" value="<?php echo $fetch_edit['name']; ?>">
                    </div>

                    <!-- Product Price -->
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" name="update_price" min="0" value="<?php echo $fetch_edit['price']; ?>">
                    </div>

                    <!-- Product genre -->
                    <div class="form-group">
                        <label>Genre</label>
                        <input type="text" name="update_genre" value="<?php echo $fetch_edit['product_genre']; ?>">
                    </div>

                    <!-- Product status -->
                    <div class="form-group">
                        <label>Status</label>
                        <input type="text" name="update_status"  value="<?php echo $fetch_edit['product_status']; ?>">
                    </div>

                    <!-- Product Detail -->
                    <div class="form-group">
                        <label>Details</label>
                        <textarea name="update_detail"><?php echo $fetch_edit['product_detail']; ?></textarea>
                    </div>

                    <!-- Product Image Update -->
                    <div class="form-group">
                        <label>Change Image</label>
                        <input type="file" name="update_image" accept="image/*">
                    </div>

                    <!-- Buttons -->
                    <div class="btn-group">
                        <button type="submit" name="update_product" class="btn success-btn">Update</button>
                        <button type="button" id="close-form" class="btn cancel-btn">Cancel</button>
                    </div>

                </form>
             <?php 
                    }
                  }

                    echo "<script>document.querySelector('.ucontainer').style.display='block'</script>";
                 }
             
             ?>

         </section>
  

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