
<?php 
   include ('../components/connection.php');
   // Include the central authentication check
  //include('../components/admin_auth.php');
   session_start();
      $admin_id = $_SESSION['admin_id'];
      if(!isset($admin_id)){
        header('location:login.php');
      }

      ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
    <link rel="stylesheet" type="text/css" href="admin_style.css?v=<?php echo time();?>">
    <title>Green Coffee admin panel - register user's Page</title>
</head>
<body>
    <?php include('../components/admin_header.php');?>
    <div>
        <div class="main">
          <div class="banner">
            <h1>register user's</h1>

          </div>
          <div class="title2">
            <a href="dashboard.php">dashboard</a><span> / register user's</span>

          </div>
           <section class="accounts">
             <h1 class="heading">register user's</h1>
             
             <div class="box-container">
                <?php 
                   $select_users = $conn->prepare("SELECT * FROM `users`");
                   $select_users->execute();

                   if($select_users->rowCount() > 0){

                     while($fetch_users = $select_users->fetch(PDO::FETCH_ASSOC)){
                            
                          $user_id = $fetch_users['id'];

                  
                
                ?>
                <div class="box">
                    <div class="profile">
                    <?php
                      $image_path = isset($fetch_users['image']) && !empty($fetch_users['image']) 
                                    ? '../images/' . $fetch_users['image'] 
                                    : '../images/default_user.png'; // fallback image
                      ?>
                      <img src="<?= $image_path ?>" alt="">


                  </div> 
                  <p>user id : <span><?= $user_id; ?></span></p>
                  <p>user name : <span><?= $fetch_users['name']; ?></span></p>
                  <p>user email : <span><?= $fetch_users['email']; ?></span></p>

                 </div>
                <?php 
                    
                     }
                    }else{
                        echo '
                          <div class="empty">
                            <p>no user register yet</p> 
                          </div>';
                      }
                ?>
                  
             </div>
           
           </section>
        </div>
    </div>
  <script type="text/javascript" src="script.js"></script>
  
  <?php include('../components/alert.php');?>
</body>
</html>