
<?php
session_start(); // Start session early at the top!
include('../components/connection.php');
//include('../components/header.php');

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

}else{
    $user_id = '';
}

// register user 

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $email = htmlspecialchars(trim($_POST['email']));
    $pass = htmlspecialchars(trim($_POST['pass']));
    $pass = sha1($pass);

    $select_user = $conn->prepare("SELECT * FROM `users` where email = ? AND password = ?");
    $select_user->execute([$email,$pass]);
    $row = $select_user->fetch(PDO::FETCH_ASSOC);

         if($select_user->rowCount() > 0){
               $_SESSION['user_id'] = $row['id'];
               $_SESSION['user_name'] = $row['name'];
               $_SESSION['user_email'] = $row['email'];
               header('location: home.php');

            
            }else{
                $message[] = 'incorrect username or password';
            }
        }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href='boxicons.min.css' rel='stylesheet'>
    <title>green coffee -login now</title>
</head>
<body>
    <div class="main-container">
        <section class="form-container">
            <div class="title">
                <img src="../images/download.png" alt="">
                 <h1>login now</h1>
                 <p>this is the login form you can login if you register now be fast!!!</p>
	<?php if(isset($_GET['registered'])): ?>
	    <p style="color: green; font-weight: bold;">Registration successful! Please log in.</p>
	<?php endif; ?>
            </div>
            <form action="" method="post">               
                <div class="input-field">
                    <p>your email <span>*</span></p>
                    <input type="email" name="email" required placeholder="enter your email" maxlength="50"
                    oninput="this.value = this.value.replace(/\s/g, '')">
                </div>


                <div class="input-field">
                    <p>your password<span>*</span></p>
                    <input type="password" name="pass" required placeholder="enter your password" maxlength="50"
                     oninput="this.value = this.value.replace(/\s/g, '')">
                </div>

                <input class="btn" type="submit" name="submit" value="login now">
                 <p>do not have account? <a href="register.php">register now</a></p>
            </form>
        </section>
    </div>
</body>
</html>