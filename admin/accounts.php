<?php
include('../components/connection.php');
session_start();
// Include the central authentication check
//include('../components/admin_auth.php');

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
    exit;
}

// fetch admins
$select_admins = $conn->prepare("SELECT * FROM `admin`");
$select_admins->execute();
$admins = $select_admins->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
    <link rel="stylesheet" type="text/css" href="admin_style.css?v=<?php echo time();?>">

    <title>Green Coffee Admin Panel - Registered Admins</title>

    <!-- Table local CSS (does NOT affect layout) -->
    <style>
        .table-list {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        .table-list th, .table-list td {
            padding: 12px 20px;
            text-align: center;
        }

        .table-list th {
            color: gray;
            font-size: 1.7rem;
            text-transform: uppercase;
        }

        .table-list td {
            font-size: 1.6rem;
            color: var(--black);
        }

      .box {
        display: inline-block;
        height: auto;
      }
  
    </style>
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
        <h1>Registered Admins</h1>
    </div>

    <!-- ------------------- Breadcrumb ------------------- -->
    <div class="title2">
        <a href="dashboard.php">dashboard</a><span>/ registered admins</span>
    </div>

    <!-- ------------------- Section ---------------------- -->
    <section class="show-post">
        <h1 class="heading">registered admins</h1>
        <div class="box-container">
            <div class="box" style="overflow-x:auto;">
                <table class="table-list">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>name</th>
                            <th>email</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><?= $admin['id']; ?></td>
                                <td><?= htmlspecialchars($admin['name']); ?></td>
                                <td><?= htmlspecialchars($admin['email']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>

        </div>

    </section>

</div>

<script src="script.js"></script>
<?php include('../components/alert.php'); ?>
</body>
</html>
