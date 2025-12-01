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

// adding products in wishlist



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
    <title>Green Coffee - order page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
        <div class="banner">
             <h1>my order</h1>
          </div>
          <div class="title2">
            <a href="home.php">home</a><span>order</span>
          </div>
           <section class="orders">
                <div class="title">
                    <img src="../images/download.png" class="logo">
                     <h1>my orders</h1>
                     <p>this is the page of order 
                        so every order is found
                        you can see the order
                     </p>
                </div>
                <div class="box-container">
                    <?php
                       $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY date DESC");
                       $select_orders->execute([$user_id]);

                       if($select_orders->rowCount()>0){
                        while($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)){
                            $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                            $select_products->execute([$fetch_order['product_id']]);

                            if($select_products->rowCount()>0){
                                while($fetch_product=$select_products->fetch(PDO::FETCH_ASSOC)){

                                
                    
                    ?>

                    <div class="box" <?php if($fetch_order['status']=='canceled'){echo 'style="border:2px solid 
                        red";';}?>>
                     <a href="view_order.php?get_id=<?= $fetch_order['id']; ?>">
                        
                            <?php if($fetch_order['status'] == 'canceled'): ?>
                                    <p class="date canceled"><i class="bx bx-x-circle"></i><span>Order Canceled</span></p>
                                <?php else: ?>
                                    <p class="date"><i class="bi bi-calendar-fill"></i><span><?= $fetch_order['date']; ?></span></p>
                                <?php endif; ?>


                        <img src="../images/<?= $fetch_product['image']; ?>" alt="" class="image">
                        <div class="row">
                            <h3 class="name"><?= $fetch_product['name']; ?></h3>
                            <p class="price">price :<?= $fetch_order['price']; ?> x <?= $fetch_order['qty']; ?></p>
                            <p class="status" style="color:
                                <?php 
                                    if($fetch_order['status'] == 'delivered') {
                                        echo 'green';
                                    } elseif($fetch_order['status'] == 'canceled') {
                                        echo 'red';
                                    } else {
                                        echo 'orange';
                                    }
                                ?>">
                                <?= $fetch_order['status']; ?>
                            </p>

                        </div>
                     </a>

                    </div>

                    <?php
                              }
                            }
                         }
                    }else{
                        echo '<P class="empty">no order takes placed yet!</p>';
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