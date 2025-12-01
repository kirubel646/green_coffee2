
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
    $id = unique_id();
    $name = $_POST['name'];
    $name = htmlspecialchars(trim($_POST['name']));
    $email = $_POST['email'];
    $email = htmlspecialchars(trim($_POST['email']));

    $pass = htmlspecialchars(trim($_POST['pass']));
    $pass = sha1($pass);

    $cpass = htmlspecialchars(trim($_POST['cpass']));
    $cpass = sha1($cpass);

    $select_user = $conn->prepare("SELECT * FROM `users` where email = ?");
    $select_user->execute([$email]);

    $row = $select_user->fetch(PDO::FETCH_ASSOC);

    if($select_user->rowCount() > 0){
        $message[] = 'email already exist';
        echo 'email already exist';
    }
    else{
        if($pass != $cpass){
            $message[] = 'confirm your password';
            echo 'confirm your password';
        }
        else{
            $user_type = 'user'; // or 'customer', or whatever you use
            $insert_user = $conn->prepare("INSERT INTO `users` (id, name, email, password, user_type) VALUES (?, ?, ?, ?, ?)");
            $insert_user->execute([$id, $name, $email, $pass, $user_type]);

           header('location: login.php?registered=true');
           $select_user = $conn->prepare("SELECT * FROM `users` where email = ? AND password = >");
           $select_user->execute([$email,$pass]);
           $row = $select_user->fetch(PDO::FETCH_ASSOC);
           
           if($select_user->rowCount() > 0){
               $_SESSION['user_id'] = $row['id'];
               $_SESSION['user_name'] = $row['name'];
               $_SESSION['user_email'] = $row['email'];

            
            }
         }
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
    <title>green coffee -register now</title>
</head>
<body>
    <div class="main-container">
        <section class="form-container">
            <div class="title">
                <img src="../images/download.png" alt="">
                 <h1>register now</h1>
                 <p>this is the registration form you can register now be fast!!!</p>
            </div>
            <form action="" method="post">
                <div class="input-field">
                    <p>your name <span>*</span></p>
                    <input type="text" name="name" required placeholder="enter your name" maxlength="50">
                </div>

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

               <div class="input-field">
                    <p>confirm password<span>*</span></p>
                    <input type="password" name="cpass" required placeholder="enter your password" maxlength="50"
                     oninput="this.value = this.value.replace(/\s/g, '')">
                </div>
                <input class="btn" type="submit" name="submit" value="register now">
                 <p>already have account? <a href="login.php">login now</a></p>
            </form>
        </section>
    </div>
</body>
</html>