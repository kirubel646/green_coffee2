<?php
include('auth_check.php');
//session_start();
include('../components/connection.php');

$user_id = $_SESSION['user_id'] ?? '';

if (isset($_POST['submit-btn'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $number = trim($_POST['number'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Simple validation
    if ($name == '' || $email == '' || $number == '' || $message == '') {
        echo "<script>alert('Please fill in all the fields.');</script>";
    } else {
        $insert = $conn->prepare("INSERT INTO `message` (user_id, name, email, number, message) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$user_id, $name, $email, $number, $message]);

        echo "<script>alert('Message sent successfully!');</script>";
        header("location: contact.php");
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

    <title>Green Coffee - contact page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
        <div class="banner">
             <h1>contact us</h1>
          </div>
          <div class="title2">
            <a href="home.php">home</a><span>contact</span>
          </div>

          <section class="services">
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

         <div class="form-container">
            <form action="" method="post">
                <div class="title">
                    <img src="../images/download.png" class="logo">
                    <h1>leave a message</h1>
                </div>

                <div class="input-field">
                   <p>your name <span>*</span></p>
                   <input type="text" name="name">  
                </div>

                <div class="input-field">
                   <p>your email <span>*</span></p>
                   <input type="email" name="email">  
                </div>

                <div class="input-field">
                   <p>your number <span>*</span></p>
                   <input type="text" name="number">  
                </div>

                <div class="input-field">
                   <p>your message <span>*</span></p>
                    <textarea name="message"></textarea>
                </div>
                <button type="submit" name="submit-btn" class="btn">send message</button>
            </form>

            
         </div>

         <div class="address">
                <div class="title">
                    <img src="../images/download.png" class="logo">
                    <h1>contact detail</h1>
                    <p>this is the contact page you can use this to contact us if you need</p>
                </div>
                <div class="box-container">
                    <div class="box">
                        <i class="bx bxs-map-pin"></i>
                        <div>
                           <h4>address</h4>
                           <p>bahirdar ,kebele 04,fasilo</p> 
                        </div>
                    </div>

                    <div class="box">
                        <i class="bx bxs-phone-call"></i>
                        <div>
                           <h4>phone</h4>
                           <p>0943378885</p> 
                        </div>
                    </div>


                    <div class="box">
                        <i class="bx bxs-map-pin"></i>
                        <div>
                           <h4>email</h4>
                           <p>kirubelman836@gmail.com</p> 
                        </div>
                    </div>


                </div>
            </div>

         <?php include('../components/footer.php') ;?>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
     
    <?php include('../components/alert.php') ;?>

    
</body>
</html>