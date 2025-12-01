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

// update product in cart
if(isset($_POST['update_cart'])){
  $car_id = $_POST['cart_id'];
  $cart_id = htmlspecialchars($_POST['cart_id'], ENT_QUOTES, 'UTF-8');
  $qty= $_POST['qty'];
  $cart_id = htmlspecialchars($_POST['qty'], ENT_QUOTES, 'UTF-8');

  $update_qty = $conn->prepare("UPDATE `cart` set qty = ? where id=?");
   $update_qty->execute([$qty,$cart_id]);

   $cuccess_msg[] = 'cart quantity updated successfully';
}

    


// delete item from wishlist
if(isset($_POST['delete_item'])){
  $car_id = $_POST['cart_id'];
  $cart_id = htmlspecialchars($_POST['cart_id'], ENT_QUOTES, 'UTF-8');
  $varify_delete_items = $conn->prepare("SELECT * FROM `cart` where id = ?");
  $varify_delete_items->execute([$cart_id]);
  if($varify_delete_items->rowCount() > 0){
    $delete_cart_id = $conn->prepare("DELETE FROM `cart` where id = ?");
    $delete_cart_id->execute([$cart_id]);

    $success_msg[] = "cart item delete successfully";
  }else{
    $warning[] = "cart item already deleted! ";
  }

}


if(isset($_POST['empty_cart'])){
    $varify_empty_item = $conn->prepare("SELECT * FROM `cart` WHERE user_id=?");
    $varify_empty_item->execute([$user_id]);

   if($varify_empty_item->rowCount() > 0){
    $delete_cart_id = $conn->prepare("DELETE FROM `cart` where user_id = ?");
    $delete_cart_id->execute([$user_id]);

    $success_msg[] = "empty successfully";
  }else{
    $warning[] = "cart item already deleted! ";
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

       
    <title>Green Coffee - cart page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
        <div class="banner">
             <h1>my cart</h1>
          </div>
          <div class="title2">
            <a href="home.php">home</a><span>cart</span>
          </div>
           <section class="products">
            <div class="title">
                <h1>products added to cart</h1>
                <div class="box-container">
                    <?php 
                      $grand_total = 0;
                      $select_cart = $conn->prepare("SELECT * FROM `cart` where user_id = ?");
                      $select_cart->execute([$user_id]);
                        
                         if($select_cart->rowCount() > 0){
                            while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                            $select_products = $conn->prepare("SELECT * FROM `products` where id = ?");
                            $select_products->execute([$fetch_cart['product_id']]);

                            if($select_products->rowCount() > 0){
                               $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                          
                    ?>

                    <form action="" method="post" class="box">
                       <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
                       <img src="../images/<?= $fetch_products['image'];?>" alt="" class="img">
                       <h3 class="name"><?= $fetch_products['name']; ?></h3>
                       <div class="flex">
                        <p class="price">price $<?= $fetch_products['price']?>/-</p>
                        <input type="number" name="qty" required min="1" value="<?=$fetch_cart['qty']; ?>"
                        max="99" maxlength="2" class="qty">
                        <button type="submit" name="update_cart" class="bx bxs-edit fa-edit"></button>
                        <p class="sub-total">sub total : <span>$<?= $sub_total= ($fetch_cart['qty']* 
                    $fetch_cart['price']); ?></span></p>
                       <button type="submit" name="delete_item" class="btn"
                        onclick="return confirm('delete this item')">delete</button>
                       </div>
                       
                    </form>
                    <?php
                            $grand_total+=$sub_total;
                             }else{
                                echo '<p class="empty">product was not found!</p>';
                             }
                            }
                         }else{
                              echo '<p class="empty">no products added yet!</p>';
                              }
                    ?>

                </div>
            </div>
            <?php 
               if($grand_total !=0){

               
            ?>

            <div class="cart-total">
                <P> total amount payment : <span>$<?= $grand_total;?>/-</span></p>
                 <div class="button">
                    <form method="post">
                      <button type="submit" name="empty_cart" class="btn"
                       onclick="return confirm('are you sure to empty your cart?')">empty cart</button>
                    </form>

                    <a href="checkout.php" class="btn">proceed to checkout</a>

               </div>
            </div>
               

            <?php } ?>
           </section>
         <?php include('../components/footer.php') ;?>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
     
    <?php include('../components/alert.php') ;?>

    
</body>
</html>