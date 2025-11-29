
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- ---------------------Bootstrap Icons CSS ---------------------------->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="js/bootstrap.bundle.min.js"></script>
    <!-- ---------------------slick slider CSS ---------------------------->
       <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>

    <link rel="stylesheet" href="css/main.css">
    <script type="tex/javascript" defer src="../img/js/script.js"></script>

    <title>Home shop</title>
</head>
<body>
<section class="popular-brands" id="products">
  <h2>POPULAR BRANDS</h2>

  <div class="control">
    <i class="bi bi-chevron-left left"></i>
    <i class="bi bi-chevron-right right"></i>
  </div>

  <div class="popular-brands-content" >
    <?php
      $select_product = $conn->prepare("SELECT * FROM `products`") or die("prepare failed: ".$conn->error);
      $select_product->execute();
      $result = $select_product->get_result();

      if($result->num_rows > 0){
          while($fetch_products = mysqli_fetch_assoc($result)){
    ?>
    <form class="card" method="post" action="index.php#products" >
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
<div class="line"></div>

        <!--------------------------------slick js link-------------------------------------->
     
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

        <!--------------------------------js link-------------------------------------->
        <script src="js/script2.js"></script>

        <script type="text/javascript" >
 $('.popular-brands-content').slick({
  lazyLoad: 'ondemand',
  slidesToShow: 4,
  slidesToScroll: 1,
  nextArrow: $('.right'),
  prevArrow: $('.left'),
  autoplay: true,
  autoplaySpeed: 2500,
  infinite: true,   // loop forever
  pauseOnHover: true,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 400,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
  ]
});

        </script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            if(window.location.hash === '#products') {
                const el = document.querySelector('#products');
                if(el) {
                    el.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
        </script>

</body>
</html>