<?php
include('../components/connection.php');
// Include the central authentication check
//include('../components/admin_auth.php');
session_start();

// 1. Authorization Check: Only logged-in admins can access this page
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
    exit;
}

$success_msg = [];
$warning_msg = [];

if(isset($_POST['register'])) {
    // Generate a unique ID for the new admin
    $id = uniqid('admin_');

    // Sanitize and validate input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));

    $pass = htmlspecialchars(trim($_POST['password']));
    $pass = sha1($pass); // Using sha1 as per the original code

    $cpass = htmlspecialchars(trim($_POST['cpassword']));
    $cpass = sha1($cpass);

    // Image handling (optional, can be simplified or removed if not needed for new admins)
    // Keeping it for consistency with the original register.php
    $image = $_FILES['image']['name'];
    $image = htmlspecialchars(trim($_FILES['image']['name']));

    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../images/'.$image;

    // Check if email already exists
    $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE email = ?");
    $select_admin->execute([$email]);

    if($select_admin->rowCount() > 0){
        $warning_msg[] = 'Admin email already exists.';
    } else {
        if($pass != $cpass) {
            $warning_msg[] = 'Confirm password not matched.';
        } else {
            // Insert new admin into the database
            $insert_admin = $conn->prepare("INSERT INTO `admin`(id, name, email, password, profile) VALUES(?,?,?,?,?)");
            $insert_admin->execute([$id, $name, $email, $pass, $image]);
            
            // Move uploaded image
            if (!empty($image)) {
                move_uploaded_file($image_tmp_name, $image_folder);
            }

            $success_msg[] = 'New admin registered successfully!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSS -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
    <link rel="stylesheet" type="text/css" href="admin_style.css?v=<?php echo time();?>">
    <title>Green Coffee Admin Panel - Register New Admin</title>
</head>
<body>

<?php include('../components/admin_header.php'); ?>

<div class="main">
    <!-- ------------------- BANNER ----------------------- -->
    <div class="banner" style="
        background: url('../images/wonbera green coffee.jpg') no-repeat;
        background-size: cover;
        background-position: center;
    ">
        <h1>Register New Admin</h1>
    </div>

    <!-- ------------------- Breadcrumb ------------------- -->
    <div class="title2">
        <a href="dashboard.php">dashboard</a><span>/ register new admin</span>
    </div>

    <!-- ------------------- Section ---------------------- -->
    <section class="form-container">
        <form action="" method="POST" enctype="multipart/form-data">
            <h3>Register New Administrator</h3>
            <div class="input-field">
                <label for="name">Admin Name <sup>*</sup></label>
                <input type="text" name="name" id="name" maxlength="20" required
                placeholder="Enter admin name" oninput="this.value.replace(/\s/g,'')">
            </div>
            <div class="input-field">
                <label for="email">Admin Email <sup>*</sup></label>
                <input type="email" name="email" id="email" maxlength="50" required
                placeholder="Enter admin email" oninput="this.value.replace(/\s/g,'')">
            </div>
            <div class="input-field">
                <label for="password">Password <sup>*</sup></label>
                <input type="password" name="password" id="password" maxlength="20" required
                placeholder="Enter password" oninput="this.value.replace(/\s/g,'')">
            </div>
            <div class="input-field">
                <label for="cpassword">Confirm Password <sup>*</sup></label>
                <input type="password" name="cpassword" id="cpassword" maxlength="20" required
                placeholder="Confirm password" oninput="this.value.replace(/\s/g,'')">
            </div>
            <div class="input-field">
                <label for="image">Select Profile Image</label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>
            <button type="submit" name="register" class="btn">Register Admin</button>
        </form>
    </section>

</div>

<script src="script.js"></script>
<?php include('../components/alert.php'); ?>
</body>
</html>