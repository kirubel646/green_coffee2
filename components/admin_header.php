<?php
include('connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
 // ← make sure session is started

if (!isset($_SESSION['admin_id'])) {
    // Redirect to login page or show error
    header('Location: login.php');
    exit();
}
}
$admin_id = $_SESSION['admin_id']; // ← assign admin ID from session
?>


<header class="header">
    <div class="flex">
        <a href="dashbord.php" class="logo"><img src="../images/logo.jpg"></a>
          <nav class="navbar">
            <a href="dashboard.php">Dashboard</a>
            <a href="add_products.php">Add Product</a>
            <a href="view_product.php">View Product</a>
            <a href="user_accont.php">Accounts</a>
            <a href="register_new_admin.php">Register Admin</a>
          </nav>
          <div class="icons">
            <i class="bx bxs-user" id="user-btn"></i>
            <i class="bx bx-list-plus" id="menu-btn"></i>
          </div>
          <div class="profile-detail">
            <?php 
               $select_profile =  $conn->prepare("SELECT*FROM `admin` WHERE id=?");
               $select_profile->execute([$admin_id]);
               
               if($select_profile->rowCount()>0){
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
               
            ?>
              <div>
                <img src="../image/<?= $fetch_profile['profile']?>;" class="logo-img" alt="">
                 <p><?= $fetch_profile['name']?>;</p>
            </div>
            <div class="flex-btn">
                <a href="profile.php" class="btn">profile</a>
                <a href="login.php" class="btn">login</a>
                <a href="../components/admin_logout.php" onclick="return confirm('logout from this website');" class="btn">logout</a>
            </div>

            <?php 
               }
            ?>

          </div>
    </div>

</header>