<?php 

include(__DIR__ . '/../components/connection.php');

// Include the central authentication check
//include('../components/admin_auth.php');
session_start();

// Check if any admin is already registered
$select_admin_count = $conn->prepare("SELECT COUNT(*) FROM `admin`");
$select_admin_count->execute();
$admin_count = $select_admin_count->fetchColumn();

// If an admin exists, redirect to login page
if ($admin_count > 0) {
    header('location: login.php');
    exit;
}

// If no admin exists, proceed with registration (initial setup)
 
     if(isset($_POST['register'])) {
        $id = uniqid('admin_');

         $name = $_POST['name'];
         $name = htmlspecialchars(trim($_POST['name']));
         $email = $_POST['email'];
         $email = htmlspecialchars(trim($_POST['email']));

         $pass = htmlspecialchars(trim($_POST['password']));
         $pass = sha1($pass);

         $cpass = htmlspecialchars(trim($_POST['cpassword']));
         $cpass = sha1($cpass);

         $image = $_FILES['image']['name'];
         $image = htmlspecialchars(trim($_FILES['image']['name']));

         $image_tmp_name = $_FILES['image']['tmp_name'];
         $image_folder = '../images/'.$image;

         $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE email = ?");
         $select_admin->execute([$email]);
         if($select_admin->rowCount() > 0){
              $warning_msg[] = 'user email already exit';
         }
         else{
            if($pass != $cpass)
            {
               $warning_msg[] = 'confirm password not matched';
            }else{
               $insert_admin = $conn->prepare("INSERT INTO `admin`(id,name,email,
               password,profile) VALUES(?,?,?,?,?)");
               $insert_admin->execute([$id,$name,$email,$pass,$image]);
               move_uploaded_file($image_tmp_name,$image_folder);
               $success_msg[] = 'new admin register';
            }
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
                     <h3>register now</h3>
                     <div class="input-field">
                        <label for="">user name <sup>*</sup></label>
                        <input type="text" name="name" maxlength="20" required
                        placeholder="Enter your username" oninput="this.value.replace(/\s/g,'')">
                     </div>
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
                       <div class="input-field">
                        <label for="">confirm password <sup>*</sup></label>
                        <input type="password" name="cpassword" maxlength="20" required
                        placeholder="confirm password" oninput="this.value.replace(/\s/g,'')">
                     </div>
                     <div class="input-field">
                        <label for="">select profile <sup>*</sup></label>
                         <input type="file" name="image" accept="image/*">
                     </div>
                     <button type="submit" name="register" class="btn">register now</button>
                     <p>already have an acount ? <a href="login.php">login now</a></p>
                   
                </form>

             </div>
           </section>
        </div>
    </div>
  <script type="text/javascript" src="script.js"></script>
  
 <?php include('../components/alert.php'); ?>

</body>
</html>