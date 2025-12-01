<?php
session_start(); // Start session early at the top!
include('../components/connection.php');

$success_msg = [];
$warning_msg = [];
$info_msg = [];
$error_msg = [];

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

}else{
    $user_id = '';
}

if(isset($_POST['logout'])){
     session_destroy();
     header("location: login.php");
}


if(isset($_POST['place_order'])){
    $name = $_POST['name'];
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');

    $number = $_POST['number'];
    $number = htmlspecialchars($_POST['number'], ENT_QUOTES, 'UTF-8');
    
    $email = $_POST['email'];
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');

    $address = $_POST['flat'] . ',' . $_POST['street'] . ',' . $_POST['city'] . ',' . $_POST['country'] . ',' . $_POST['pincode'];
    $address = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');


    $address_type = $_POST['address_type'];
    $address_type = htmlspecialchars($_POST['address_type'], ENT_QUOTES, 'UTF-8');
    
    $method = $_POST['method'];
    $method = htmlspecialchars($_POST['method'], ENT_QUOTES, 'UTF-8');

    $varify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
    $varify_cart->execute([$user_id]);

    if(isset($_GET['get_id'])){
      $get_product = $conn->prepare("SELECT * FROM `products` where id = ? LIMIT 1");
      $get_product->execute([$_GET['get_id']]);

      if($get_product->rowCount() > 0){
    $date = date('Y-m-d H:i:s');
    $status = 'pending';
    $payment_status = 'mobile banking'; // or your actual logic

    while($fetch_p = $get_product->fetch(PDO::FETCH_ASSOC)){
        $insert_order = $conn->prepare("INSERT INTO `orders` 
        (id, user_id, name, number, email, address, address_type, method, product_id, price, qty, date, status, payment_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $insert_order->execute([
            unique_id(), $user_id, $name, $number, $email, $address,
            $address_type, $method, $fetch_p['id'], $fetch_p['price'],
            1, $date, $status, $payment_status
        ]);
        header('location: order.php');
    }
}

      else{
        $warning_msg[] = 'something went wrong';
      }
    }
        elseif($varify_cart->rowCount() > 0){
        $insert_order = $conn->prepare("INSERT INTO `orders` 
        (id, user_id, name, number, email, address, address_type, method, product_id, price, qty, date, status,payment_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)");


        $date = date('Y-m-d H:i:s');  // Define the date ONCE before the loop
        $status = "pending"; 
        $payment_status = "mobile bancking";

        while($f_cart = $varify_cart->fetch(PDO::FETCH_ASSOC)){
            $insert_order->execute([
                unique_id(), $user_id, $name, $number, $email, $address,
                $address_type, $method, $f_cart['product_id'], $f_cart['price'],
                $f_cart['qty'], $date,  $status,$payment_status
            ]);
    }

    $delete_cart_id = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
    $delete_cart_id->execute([$user_id]);

    header('location: order.php');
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
     <!-- Include this to enable boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
     <link href='boxicons.min.css' rel='stylesheet'>
    <title>Green Coffee -checkout page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
        <div class="banner">
             <h1>checkout summary</h1>
          </div>
          <div class="title2">
            <a href="home.php">home</a><span>checkout summary</span>
          </div>
           <section class="checkout">
              <div class="title">
                <img src="../images/download.png" class="logo" alt="Logo">
                <h1>Checkout Summary</h1>
                <p>This is the checkout page used to review the products you've added.</p>
              </div>

              <div class="summary">
                <h3>My Bag</h3>
                <div class="box-container">
                  <?php 
                    $grand_total = 0;
                    if (isset($_GET['get_id'])) {
                      $select_get = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                      $select_get->execute([$_GET['get_id']]);
                      while ($fetch_get = $select_get->fetch(PDO::FETCH_ASSOC)) {
                        $sub_total = $fetch_get['price'];
                        $grand_total += $sub_total;
                  ?>
                  <div class="flex">
                    <img src="../images/<?= $fetch_get['image']; ?>" class="image" alt="">
                    <div>
                      <h3 class="name"><?= $fetch_get['name']; ?></h3>
                      <p class="price">$<?= $fetch_get['price']; ?></p>
                    </div>
                  </div>
                  <?php
                      }
                    } else {
                      $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                      $select_cart->execute([$user_id]);
                      if ($select_cart->rowCount() > 0) {
                        while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                          $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                          $select_products->execute([$fetch_cart['product_id']]);
                          $fetch_product = $select_products->fetch(PDO::FETCH_ASSOC);
                          $sub_total = $fetch_product['price'] * $fetch_cart['qty'];
                          $grand_total += $sub_total;
                  ?>
                  <div class="flex">
                    <img src="../images/<?= $fetch_product['image']; ?>" alt="">
                    <div>
                      <h3 class="name"><?= $fetch_product['name']; ?></h3>
                      <p class="price">$<?= $fetch_product['price']; ?> x <?= $fetch_cart['qty']; ?></p>
                    </div>
                  </div>
                  <?php 
                        }
                      } else {
                        echo "<p class='empty'>Your cart is empty!</p>";
                      }
                    }
                  ?>
                </div>
                <div class="grand-total"><strong>Total Payable:</strong> $<?= $grand_total; ?>/-</div>
              </div>

              <form action="" method="post" class="billing-form">
                <h3>Billing Details</h3>
                <div class="flex">
                  <div class="box">
                    <div class="input-field">
                      <p>Your Name <span>*</span></p>
                      <input type="text" name="name" required maxlength="50" placeholder="Enter your name" class="input">
                    </div>
                    <div class="input-field">
                      <p>Your Number <span>*</span></p>
                      <input type="number" name="number" required maxlength="10" placeholder="Enter your number" class="input">
                    </div>
                    <div class="input-field">
                      <p>Your Email <span>*</span></p>
                      <input type="email" name="email" required maxlength="50" placeholder="Enter your email" class="input">
                    </div>
                    <div class="input-field">
                      <p>Payment Method <span>*</span></p>
                      <select name="method" class="input">
                        <option value="cash on delivery">Cash on Delivery</option>
                        <option value="credit or debit card">Credit/Debit Card</option>
                        <option value="net banking">Mobile Banking</option>
                        <option value="paytm">Paytm</option>
                      </select>
                    </div>
                    <div class="input-field">
                      <p>Address Type <span>*</span></p>
                      <select name="address_type" class="input">
                        <option value="home">Home</option>
                        
                        <option value="office">Office</option>
                      </select>
                    </div>
                  </div>

                  <div class="box">
                    <div class="input-field">
                      <p>Address Line 01 <span>*</span></p>
                      <input type="text" name="flat" required maxlength="50" placeholder="e.g., Flat & Building" class="input">
                    </div>
                    <div class="input-field">
                      <p>Address Line 02 <span>*</span></p>
                      <input type="text" name="street" required maxlength="50" placeholder="e.g., Street Name" class="input">
                    </div>
                    <div class="input-field">
                      <p>City Name <span>*</span></p>
                      <input type="text" name="city" required maxlength="50" placeholder="Enter your city name" class="input">
                    </div>
                    <div class="input-field">
                      <p>Country Name <span>*</span></p>
                      <input type="text" name="country" required maxlength="50" placeholder="Enter your country" class="input">
                    </div>
                    <div class="input-field">
                      <p>Pincode <span>*</span></p>
                      <input type="text" name="pincode" required maxlength="6" placeholder="e.g., 123456" class="input">
                    </div>
                  </div>
                </div>
                <button type="submit" name="place_order" class="btn" style="width: 100%; margin-bottom: .5rem;">Place Order</button>

              </form>
            </section>

         
         <?php include('../components/footer.php') ;?>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
     
    <?php include('../components/alert.php') ;?>

    
</body>
</html>