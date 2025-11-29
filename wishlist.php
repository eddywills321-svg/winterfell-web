<?php
include 'connection.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
}

// ========================== DELETE ONE ITEM ==========================
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    // Delete product from wishlist
    $del_stmt = $conn->prepare("DELETE FROM `wishlist` WHERE id = ? AND user_id = ?");
    $del_stmt->bind_param("ii", $delete_id, $user_id);
    $del_stmt->execute();

    $_SESSION['toast_icon'] = 'success';
    $_SESSION['toast_message'] = 'Product removed from wishlist!';
    header("Location: wishlist.php");
    exit;
}

// ========================== DELETE ALL ITEMS ==========================
if (isset($_GET['delete_all']) && $_GET['delete_all'] === "true") {
    $del_all = $conn->prepare("DELETE FROM wishlist WHERE user_id = ?");
    $del_all->bind_param("i", $user_id);
    $del_all->execute();

    $_SESSION['toast_icon'] = 'success';
    $_SESSION['toast_message'] = 'All products removed from wishlist!';
    header("Location: wishlist.php");
    exit;
}
?>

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

 
    <title>wishlist page</title>
</head>
<body>
<?php include 'header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>My Wishlist</h1>
        <p>Check your favorite products added to wishlist.</p>
        <a href="shop.php"><span>Back to </span>Shop</a>
    </div>
</div>

<section class="shop" id="shop">
    <h1 class="title">Products Added to Wishlist</h1>

    <div class="box-container">
        <?php
        $grand_total = 0;
        $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
        $select_wishlist->bind_param("i", $user_id);
        $select_wishlist->execute();
        $result = $select_wishlist->get_result();

        if ($result->num_rows > 0) {
            while ($fetch_wishlist = $result->fetch_assoc()) {
                ?>
                <form class="box" method="post" action="shop.php#shop">
                    <div class="img-container">
                        <img src="img/<?php echo $fetch_wishlist['image']; ?>" alt="">
                        <div class="price"><?php echo $fetch_wishlist['price']; ?> XAF</div>
                    </div>
                    <div class="name"><?php echo $fetch_wishlist['name']; ?></div>

                    <input type="hidden" name="product_id" value="<?php echo $fetch_wishlist['id']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo $fetch_wishlist['name']; ?>">
                    <input type="hidden" name="product_price" value="<?php echo $fetch_wishlist['price']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo $fetch_wishlist['image']; ?>">

                    <div class="icon">
                        <a href="view_page.php?pid=<?php echo $fetch_wishlist['pid']; ?>" class="bi bi-eye-fill"></a>
                        <a href="#" class="bi bi-x delete-btn" data-id="<?php echo $fetch_wishlist['id']; ?>"></a>
                        <button type="submit" name="add_to_cart" class="bi bi-cart"></button>
                    </div>
                </form>
                <?php
                $grand_total += $fetch_wishlist['price'];
            }
        } else {
            echo '<p class="empty">Your wishlist is empty!</p>';
        }
        ?>
    </div>

    <div class="wishlist_total">
        <p>Total amount payable: <span><?php echo $grand_total; ?> XAF</span></p>
        <a href="shop.php" class="btn">Continue Shopping</a>
        <a href="#" class="btn delete-all-btn <?php echo ($grand_total) ? '' : 'disable'; ?>">Delete All</a>
    </div>
</section>

<div class="line2"></div>
<?php include 'footer.php'; ?>


        <script type="text/javascript" src="js/script2.js"></script>
        <!--------------------------sweet alert-------------------------->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
// Delete single item
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.preventDefault();
        let id = this.getAttribute('data-id');

        Swal.fire({
            title: 'Remove Product?',
            text: "This product will be removed from your wishlist.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "wishlist.php?delete=" + id;
            }
        });
    });
});

// Delete all items
document.querySelector('.delete-all-btn')?.addEventListener('click', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Are you sure?',
        text: "This will delete your entire wishlist.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "wishlist.php?delete_all=true";
        }
    });
});

// SweetAlert toast messages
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