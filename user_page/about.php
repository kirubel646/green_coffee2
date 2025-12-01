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

?>

<style type="text/style" href="style.css">
      <?php //include('style.css'); ?>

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
    <title>Green Coffee - about us page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
          <div class="banner">
             <h1>about us</h1>
          </div>
          <div class="title2">
            <a href="home.php">home</a><span>about</span>
          </div>
          <div class="about-catagory">
             <div class="box">
                <img src="../images/3.webp" alt="">
                <div class="detail">
                    <span>coffee</span>
                    <h1>lemon green</h1>
                    <a href="view_products.php" class="btn">shop now</a>
                </div>
             </div>

             <div class="box">
                <img src="../images/about.png">
                <div class="detail">
                    <span>coffee</span>
                    <h1>lemon Teaname</h1>
                    <a href="view_products.php" class="btn">shop now</a>
                </div>
             </div>

             <div class="box">
                <img src="../images/2.webp" alt="">
                <div class="detail">
                    <span>coffee</span>
                    <h1>lemon Teaname</h1>
                    <a href="view_products.php" class="btn">shop now</a>
                </div>
             </div>


             <div class="box">
                <img src="../images/1.webp" alt="">
                <div class="detail">
                    <span>coffee</span>
                    <h1>lemon green</h1>
                    <a href="view_products.php" class="btn">shop now</a>
                </div>
             </div>
          </div>
          

          <section class="services">
            <div class="title">
                <img src="../images/download.png" class="logo">
                  <h1>why choose us</h1>
                  <p>we need to adress 
                     the coffee all 
                     over the orld
                  </p>
            </div>
            <div class="box-container">
              <div class="box">
                <img src="../images/icon2.png" alt="">
                <div class="detail">
                   <h3>great savings</h3>
                   <p>save big every order</p>

                </div>
              </div>

              <div class="box">
                <img src="../images/icon1.png" alt="">
                <div class="detail">
                   <h3>24*7 support</h3>
                   <p>one-on-one support</p>

                </div>
              </div>
              <div class="box">
                <img src="../images/icon0.png" alt="">
                <div class="detail">
                   <h3>gift vouchers</h3>
                   <p>vouchers on every festivals</p>
                </div>
              </div>
              <div class="box">
                <img src="../images/icon.png" alt="">
                <div class="detail">
                   <h3>worldwide delivery</h3>
                   <p>dropship worldwide</p>
                </div>
              </div>
            </div>
         </section>

         <div class="about">
            <div class="row">
               <div class="img-box">
                  <img src="../images/3.png" alt="">
               </div>
               <div class="detail">
                  <h1>visit our
                     beautiful 
                     shoproom</h1>
                  <p>in this 
                     beautiful 
                     shop there 
                     is the local
                      ethiopian 
                      green 
                      coffee 
                      with cheap
                       price so 
                       wellcome</p>
                  <a href="view_products.php" class="btn">shop now</a>

               </div>
            </div>
         </div>

         <div class="testimonial-container">
            <div class="title">
               <img src="../images/download.png" class="logo" alt="">
                <h1>what people say about us</h1>
                <p>the people says what about us 
                  and about our product it is use to 
                  make as strong
                </p>
         </div>
                <div class="container">
                  <div class="testimonial-items active">
                     <img src="../images/01.jpg" alt="">
                     <h1>kira man</h1>
                     <p>the people says what about us 
                        and about our product it is use to 
                        make as strong
                     </p>
                  </div>

                  <div class="testimonial-items">
                     <img src="../images/02.jpg" alt="">
                     <h1>habte man</h1>
                     <p>the people says what about us 
                        and about our product it is use to 
                        make as strong
                     </p>
                  </div>

                  <div class="testimonial-items">
                     <img src="../images/03.jpg" alt="">
                     <h1>abrsh man</h1>
                     <p>the people says what about us 
                        and about our product it is use to 
                        make as strong
                     </p>
                  </div>

                  <div class="left-arrow" onclick="nextSlide()">
                     <i class="bx bxs-left-arrow-alt"></i>
                  </div>

                  <div class="right-arrow" onclick="prevSlide()">
                     <i class="bx bxs-right-arrow-alt"></i>
                  </div>


                </div>
            </div>
       

        <?php include('../components/footer.php') ;?>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
     
    <?php include('../components/alert.php') ;?>
</body>
</html