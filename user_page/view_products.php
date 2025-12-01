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
     <!-- Include this in your <head> to enable boxicons -->
     <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
     <link href='boxicons.min.css' rel='stylesheet'>
    <title>Green Coffee - shop page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
        <div class="banner">
             <h1>shop</h1>
          </div>
          <div class="title2">
            <a href="home.php">home</a><span>our shop</span>
          </div>
           <section class="products">
             <div class="box-container">
                <?php
                $select_products = $conn->prepare("SELECT * FROM `products`");
                $select_products->execute(); 

                if($select_products->rowCount() > 0){
                    while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){


                ?>
                 <form action="" method="post" class="box">
                    <img src="../images/<?= $fetch_products['image']; ?>" 
                    class="img" style="width: 100%; height: 200px; object-fit: cover; display: block;">
                    


                    <div class="button">
                      <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                      <button type="submit" name="add_to_wishlist"><i class="bx bx-heart"></i></button>
                      <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="bx bxs-show"></a>
                     
                    </div>
                    <h3 class="name"><?=$fetch_products['name']; ?></h3>
                    <input type="hidden" name="product_id" value="<?=$fetch_products['id']; ?>">
                    <div class="flex">
                      <p class="price">price $<?=$fetch_products['price']; ?></p>
                      <input type="number" name="qty" class="qty" required min="1"
                       max="99" maxlength="2">

                    </div>
                    <a href="checkout.php?get_id=<?=$fetch_products['id']; ?>" class="btn">buy now</a>
                     
                  </form>
                <?php 
                  } 
                }else{
                     echo '<p class="empty">no products added yet!</p>';
                }
                ?>

             </div>
           </section>
         <?php include('../components/footer.php') ;?>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
     
    <?php include('../components/alert.php') ;?>

    
</body>
</html>