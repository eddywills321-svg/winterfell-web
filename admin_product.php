<?php

include 'connection.php';

if (isset($_SESSION['message'])) {
    echo '
    <div class="message">
        <span>' . $_SESSION['message'] . '</span>
        <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
    </div>';
    unset($_SESSION['message']); // prevent showing again on refresh
}

session_start();
$admin_id = $_SESSION['admin_name'];

if(!isset($admin_id)){
    header('location:login.php');
}

if(isset($_POST['logout'])){
    session_destroy();
    header('location:login.php');
}
//adding product to database
if (isset($_POST['add_product'])) {
    $product_name = trim($_POST['name']);
    $product_price = trim($_POST['price']);
    $product_genre = trim($_POST['product_genre']);
    $product_status = trim($_POST['product_status']);
    $product_detail = trim($_POST['detail']);
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../img/' . $image;

    // Step 1: Check if product already exists
    $check_stmt = $conn->prepare("SELECT id FROM products WHERE name = ?");
    if (!$check_stmt) {
        die("Prepare failed for SELECT: " . $conn->error);
    }

    $check_stmt->bind_param("s", $product_name);
    $check_stmt->execute();
    $check_stmt->store_result(); 

    if ($check_stmt->num_rows > 0) {
         $_SESSION['toast_icon'] = 'warning';
        $_SESSION['toast_message'] = 'Product already Exist';
        $check_stmt->close();
    } else {
        $check_stmt->close();

        // Step 2: Proceed with insert if not exists
        $insert_stmt = $conn->prepare("INSERT INTO products (name, price,product_genre,product_status product_detail, image) VALUES (?,?,?, ?, ?, ?)");
        if (!$insert_stmt) {
            die("Prepare failed for INSERT: " . $conn->error);
        }

        $insert_stmt->bind_param("sdssss", $product_name, $product_price, $product_detail, $image); // 'd' for decimal price
        if ($insert_stmt->execute()) {
            if ($image_size > 2000000) {
                $message[] = 'Image size is too large';
            } else {
                move_uploaded_file($image_tmp_name, $image_folder);
                        $_SESSION['toast_icon'] = 'success';
                        $_SESSION['toast_message'] = 'Product Added Successfully!';
                header("Location: admin_product.php");
                exit();
            }
        } else {
        $_SESSION['toast_icon'] = 'warning';
        $_SESSION['toast_message'] = 'Failed to Add Product';
        }

        $insert_stmt->close();
    }
}

// delete product from database
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    // fetch image name
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $image_path = "../img/" . $row['image'];
        if (is_file($image_path)) {
            unlink($image_path);
        }
    }

    // delete from all related tables
    $tables = ['products', 'cart', 'wishlist'];
    foreach ($tables as $table) {
        $stmt = $conn->prepare("DELETE FROM `$table` WHERE " . ($table === 'products' ? "id" : "pid") . " = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
    }if($stmt->execute()){
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Product Deleted Successfully!';
        header('location:admin_product.php');
        exit;
    }
    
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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css\style.css">
    <title>admin product</title>
</head>
<body>
            <?php
                 include'admin_header.php';
            ?>

           
            <div class="line2"></div>
            <section class="form-container">

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="input-field">
                        <label for="">product name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="input-field">
                        <label for="">product price</label>
                        <input type="text" name="price" required>
                    </div>
                    <div class="input-field">
                        <label for="">product genre</label>
                        <input type="text" name="product_genre" required>
                    </div>
                    <div class="input-filed">
                        <label>Status</label>
                        <select name="product_status" required>
                            <option value="New">New</option>
                            <option value="Old">Old</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <label for="">product detail</label>
                        <textarea name="detail" id=""></textarea>
                    </div>
                    <div class="input-field">
                        <label for="">product image</label>
                        <input type="file" name="image" accept="img/jpg, img/png, img/webpg" required>
                    </div>
                    <input type="submit" name="add_product" value="add product" class="btn">
                </form>
            </section>
            <div class="lin"></div>
            <div class="lin"></div>
            <section class="show-products">
                <div class="box-container">
                    <?php
                        $select_product = $conn->prepare("SELECT * FROM `products` ") or die('prepaire failed(check table): '.$conn->error);
                        //$select_product->store_result();
                        $select_product->execute();
                        $result = $select_product->get_result();
                        if ($result->num_rows>0){
                            while($fetch_product = mysqli_fetch_assoc($result)){
                                    
                    ?>
                    
                    <div class="box">
                            <a href="admin_view_page.php?pid=<?php echo $fetch_product['id'];?>">
                                <img src="../book/<?php echo $fetch_product['image']; ?>" alt="" >
                            </a>
                            <p class="price">Price: <?php echo $fetch_product['price']; ?> XAF</p>
                            <h4 class="name"><?php echo $fetch_product['name']; ?></h4>
                            <details  class="detail-box"><?php echo $fetch_product['product_detail']; ?></details>
                            <a href="admin_product.php?edit=<?php echo $fetch_product['id']; ?>" class="edit">edit</a>
                            <a href="#" class="delete" data-id="<?php echo $fetch_product['id']; ?>">delete</a>
                     </div>

                     
                    <?php
                            }
                        }else{
                                echo'     
                                      <div class="empty">
                                            <p>no products added yet!</p>
                                     </div>';
                            }
                    ?>

                </div>
            </section>

            <div class="line"></div>
            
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
            <script type="text/javascript" src="js/script.js"></script>
            <script>
                const closeBtn = document.querySelector('#close-form');
                closeBtn.addEventListener('click', () => {
                    document.querySelector('.ucontainer').style.display = 'none';
                });
            </script>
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

            // Delete single item
            document.querySelectorAll('.delete').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    let id = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Remove Product?',
                        text: "This product will be deleted copmletely!.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Confirm',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "admin_product.php?delete=" + id;
                        }
                    });
                });
            });

        </script>
    
</body>
</html>