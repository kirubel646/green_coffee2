<?php 
   include ('../components/connection.php');
   session_start();
      $admin_id = $_SESSION['admin_id'];
      if(!isset($admin_id)){
        header('location:login.php');
      }

      // Fetch admin profile data
      $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
      $select_profile->execute([$admin_id]);
      $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

      // Initialize message arrays
      $success_msg = [];
      $warning_msg = [];
      $error_msg = [];

      // Handle profile update logic
      if(isset($_POST['update'])){
         $name = htmlspecialchars(trim($_POST['name']));
         $email = htmlspecialchars(trim($_POST['email']));
         
         // 1. Update name and email
         $update_admin = $conn->prepare("UPDATE `admin` SET name = ?, email = ? WHERE id = ?");
         $update_result = $update_admin->execute([$name, $email, $admin_id]);

         if ($update_result) {
             $success_msg[] = 'Profile (Name and Email) updated successfully!';
         } else {
             $error_msg[] = 'Profile update failed!';
         }

         // 2. Handle password update if provided
         if(!empty($_POST['new_pass'])){
            $old_pass = sha1($_POST['old_pass']);
            $new_pass = sha1($_POST['new_pass']);
            $c_pass = sha1($_POST['c_pass']);

            if($old_pass != $fetch_profile['password']){
               $warning_msg[] = 'Old password not matched!';
            }elseif($new_pass != $c_pass){
               $warning_msg[] = 'Confirm password not matched!';
            }else{
               $update_pass = $conn->prepare("UPDATE `admin` SET password = ? WHERE id = ?");
               $pass_update_result = $update_pass->execute([$c_pass, $admin_id]);
               
               if ($pass_update_result) {
                   $success_msg[] = 'Password updated successfully!';
               } else {
                   $error_msg[] = 'Password update failed!';
               }
            }
         }
         
         // Store messages in session before redirecting
         $_SESSION['success_msg'] = $success_msg;
         $_SESSION['warning_msg'] = $warning_msg;
         $_SESSION['error_msg'] = $error_msg;

         // Redirect to prevent form resubmission and display messages
         header('location:profile.php'); 
         exit();
      }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
    <link rel="stylesheet" type="text/css" href="admin_style.css?v=<?php echo time( );?>">
    <title>Green Coffee admin panel - Profile Page</title>

    <style>
    /* Custom CSS to fix the overlapping form fields on the profile page */
    .profile-update .flex {
        display: flex;
        flex-wrap: wrap;
        gap: 2rem; /* Increased vertical and horizontal spacing between rows/columns */
        justify-content: space-between;
    }

    .profile-update .inputBox {
        /* Changed to 100% width to match the button width (single column layout) */
        flex: 1 1 96%; 
    }

    .profile-update .inputBox span {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 1.2rem;
        color: #333;
    }

    .profile-update .box {
        width: 96%;
        padding: 1.2rem 1.4rem;
        font-size: 1.2rem;
        color: #333;
        border: 0.1rem solid #ccc;
        border-radius: 0.5rem;
        /* Removed margin to rely on the gap property for spacing */
        margin: 0; 
    }

    /* Ensure the submit button is full width (already 100%) */
    .profile-update .btn {
        width: 100%;
        margin-top: 1rem;
    }

    /* Optional: Add some padding to the section */
    .profile-update {
        padding: 2rem;
    }

    .profile-update .btn:hover {
    background-color:var(--green);
    color: #fff;
}
</style>


</head>
<body>
    <?php include('../components/admin_header.php');?>
    <div>
        <div class="main">
          <div class="banner">
            <h1>Admin Profile</h1>
          </div>
          <div class="title2">
            <a href="dashboard.php">dashboard</a><span> / profile</span>
          </div>
           <section class="profile-update">
             <h1 class="heading">Update Profile</h1>
             
             <form action="" method="post" enctype="multipart/form-data">
                <div class="flex">
                    <div class="inputBox">
                        <span>Username :</span>
                        <input type="text" name="name" value="<?= $fetch_profile['name']; ?>" required class="box">
                    </div>
                    <div class="inputBox">
                        <span>Email :</span>
                        <input type="email" name="email" value="<?= $fetch_profile['email']; ?>" required class="box">
                    </div>
                    <div class="inputBox">
                        <span>Old Password :</span>
                        <input type="password" name="old_pass" placeholder="Enter previous password" class="box">
                    </div>
                    <div class="inputBox">
                        <span>New Password :</span>
                        <input type="password" name="new_pass" placeholder="Enter new password" class="box">
                    </div>
                    <div class="inputBox">
                        <span>Confirm Password :</span>
                        <input type="password" name="c_pass" placeholder="Confirm new password" class="box">
                    </div>
                    <div class="inputBox">
                        <span>Profile Picture :</span>
                        <input type="file" name="image" accept="image/jpg, image/jpeg, image/png, image/webp" class="box">
                        <input type="hidden" name="old_image" value="<?= $fetch_profile['profile']; ?>">
                    </div>
                </div>
                <input type="submit" value="Update Profile" name="update" class="btn">
             </form>
           </section>
        </div>
    </div>
    <script src="../components/script.js"></script>
    <?php include('../components/alert.php');?> 
</body>
</html>