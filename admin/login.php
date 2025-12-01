<?php 
   include_once('../components/connection.php');
   // Include the central authentication check
  //include('../components/admin_auth.php');
   session_start();

   if (isset($_POST['login'])) {

      $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
      $pass = sha1($_POST['password']); // Hash to match stored one

      $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE email = ? AND password = ?");
      $select_admin->execute([$email, $pass]);

      if ($select_admin->rowCount() > 0) {
         $fetch_admin_id = $select_admin->fetch(PDO::FETCH_ASSOC);
         $_SESSION['admin_id'] = $fetch_admin_id['id'];
         header('location: dashboard.php');
         exit;
      } else {
         $warning_msg[] = 'Incorrect username or password';
      }
   }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
   <link rel="stylesheet" type="text/css" href="admin_style.css?v=<?php echo time();?>">
    <title>Green Coffee admin panel - register Page</title>
</head>
<body>
    <div>
        <div class="main">
           <section>
             <div class="form-container" id="admin_login">
                <form action="" method="POST" enctype="multipart/form-data">
                     <h3>login now</h3>
                     
                      <div class="input-field">
                        <label for="">user email <sup>*</sup></label>
                        <input type="email" name="email" maxlength="20" required
                        placeholder="Enter your email" oninput="this.value.replace(/\s/g,'')">
                     </div>
                      <div class="input-field">
                        <label for="">user password <sup>*</sup></label>
                        <input type="password" name="password" maxlength="20" required
                        placeholder="Enter your password" oninput="this.value.replace(/\s/g,'')">
                     </div>

                     <button type="submit" name="login" class="btn">login now</button>
                     <p>do not have an acount ? <a href="register.php">register now</a></p>
                   
                </form>

             </div>
           </section>
        </div>
    </div>
  <script type="text/javascript" src="script.js"></script>
  
  <?php include('../components/alert.php');?>
</body>
</html>