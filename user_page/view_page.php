<?php
include('auth_check.php');

//session_start(); // Start session early at the top!
include('../components/connection.php');

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

}else{
    $user_id = '';
}

if(isset($_POST['logout'])){
     session_destroy();
     header("location: login.php");
}

// addingg products in wishlist

if(isset($_POST['add_to_wishlist'])){
   $id = unique_id();
   $product_id = $_POST['product_id'];

   $varify_wishlist = $conn->prepare("SELECT *FROM `wishlist` where user_id = ? AND product_id = ?");
    $varify_wishlist->execute([$id,$product_id]);
    $cart_num = $conn->prepare("SELECT * FROM `cart` where user_id = ? AND product_id = ?");
    $cart_num->execute([$id,$product_id]);
    if($varify_wishlist->rowCount() > 0){
      $warning_msg[] = 'product already exist in your wishlist';
    }elseif($cart_num->rowCount() > 0){
      $warning_msg[] = 'product already exist in your cart';
    }else{
      $select_price = $conn->prepare("SELECT *FROM `products` where id = ? LIMIT 1");
      $select_price->execute([$product_id]);
      $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);
      $insert_wishlist = $conn->prepare("INSERT INTO `wishlist` 
      (id,user_id,product_id,price) values(?,?,?,?)");
      $insert_wishlist->execute([$id,$user_id,$product_id,$fetch_price['price']]);
      $success_msg[] = 'product added to wishlist successfully';


    }
    }


    // addingg products in cart

if(isset($_POST['add_to_cart'])){
   $id = unique_id();
   $product_id = $_POST['product_id'];

    $qty = $_POST['qty'];
    $p_id = htmlspecialchars($_POST['qty'], ENT_QUOTES, 'UTF-8');


    $varify_cart = $conn->prepare("SELECT * FROM `cart` where user_id = ? AND product_id = ?");
    $varify_cart->execute([$id,$product_id]);

    $max_cart_items = $conn->prepare("SELECT *FROM `cart` where user_id = ?");
    $max_cart_items->execute([$user_id]);

    if($varify_cart->rowCount() > 0){
      $warning_msg[] = 'product already exist in your wishlist';
    }elseif($max_cart_items->rowCount() > 20){
      $warning_msg[] = 'cart full';
    }else{
      $select_price = $conn->prepare("SELECT *FROM `products` where id = ? LIMIT 1");
      $select_price->execute([$product_id]);
      $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);
      $insert_cart = $conn->prepare("INSERT INTO `cart` 
      (id,user_id,product_id,price,qty) values(?,?,?,?,?)");
      $insert_cart->execute([$id,$user_id,$product_id,$fetch_price['price'],$qty]);
      $success_msg[] = 'product added to cart successfully';


    }
    }



?>


<style type="text/style" href="style.css">
    <?php include('style.css'); ?>

</style>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style2.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href='boxicons.min.css' rel='stylesheet'>

    <title>Green Coffee - product detail page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
        <div class="banner">
             <h1>product detail</h1>
          </div>
          <div class="title2">
            <a href="home.php">home</a><span>product detail</span>
          </div>
           <section class="view_page">
             <?php
             
               if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];
    $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
    $select_products->execute([$pid]);

    if ($select_products->rowCount() > 0) {
        // FETCH ONE PRODUCT
        $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
        ?>
        <form action="" method="post">
            <img src="../images/<?php echo $fetch_products['image']; ?>" alt="">

            <div class="detail">
                <div class="price">$<?php echo $fetch_products['price']; ?>/-</div>
                <div class="name"><?php echo $fetch_products['name']; ?></div>
                <div class="detail">
                    <p>This website is important to you.  
                        Please share this website with your friends — it supports us.
                    </p>
                </div>
                <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                <div class="button">
                    <button type="submit" name="add_to_wishlist" class="btn">
                        Add to wishlist <i class="bx bx-heart"></i>
                    </button>
                    <input type="hidden" name="qty" value="1" min="0" class="quantity">
                    <button type="submit" name="add_to_cart" class="btn">
                        Add to cart <i class="bx bx-cart"></i>
                    </button>
                </div>
            </div>
        </form>
        <?php
    } else {
        echo "<p class='error'>Product not found.</p>";
          }
      }

        
             ?>
             
           </section>
         <?php include('../components/footer.php') ;?>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
     
    <?php include('../components/alert.php') ;?>

    
</body>
</html>