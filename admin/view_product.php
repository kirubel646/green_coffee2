<?php 
   include ('../components/connection.php');
   // Include the central authentication check
   //include('../components/admin_auth.php');
   session_start();
      $admin_id = $_SESSION['admin_id'];
      if(!isset($admin_id)){
        header('location:login.php');
      }
      // delete product
      if(isset($_POST['delete'])){
           $p_id = $_POST['product_id'];
           $p_id = htmlspecialchars($_POST['product_id'], ENT_QUOTES, 'UTF-8');

           $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ? ");
           $delete_product->execute([$p_id]);
           $success_msg[] = 'product deleted successfully';
      }    
      

      ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
   <link rel="stylesheet" type="text/css" href="admin_style.css?v=<?php echo time();?>">
    <title>Green Coffee admin panel - all products Page</title>
</head>
<body>
    <?php include('../components/admin_header.php');?>
    <div>
        <div class="main">
          <div class="banner">
            <h1>all product</h1>

          </div>
          <div class="title2">
            <a href="dashboard.php">dashboard</a><span>/ all products</span>

          </div>
           <section class="show-post">
             <h1 class="heading">all products</h1>
             <div class="box-container">
                <?php 
                  $select_products = $conn->prepare("SELECT * FROM `products`");
                  $select_products->execute();

                  if($select_products->rowCount() > 0){
                    while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){

                      // today added for test only
                      $get_admin = $conn->prepare("SELECT name FROM admin WHERE id = ?");
                      $get_admin->execute([$fetch_products['admin_id']]);
                      $added_by = $get_admin->fetchColumn();

                  
                ?>
                <form action="" method="post" class="box">
                    <input type="hidden" name="product_id" value="<?= $fetch_products['id']; ?>">
                    
                    <?php if ($fetch_products['image'] != ''): ?>
                        <img src="../images/<?= $fetch_products['image']; ?>" class="image">
                    <?php endif; ?>

                    <div class="status" style="color: <?= $fetch_products['status'] == 'active' ? 'green' : 'red'; ?>;">
                        <?= $fetch_products['status']; ?>
                    </div>


                     <!-- ths is also for test not real code -->
                    <div class="price">$<?= $fetch_products['price']; ?>/-</div>
                  <div class="title"><?= $fetch_products['name']; ?></div>

                  <?php
                  // Fetch admin name
                  $get_admin = $conn->prepare("SELECT name FROM admin WHERE id = ?");
                  $get_admin->execute([$fetch_products['admin_id']]);
                  $added_by = $get_admin->fetchColumn();
                  ?>
                    <p><strong>Added by:</strong> <?= htmlspecialchars($admin_id) ?></p>

                    
                    
                    <div class="flex-btn">
                        <a href="edit_product.php?id=<?= $fetch_products['id']; ?>"
                        class="btn">edit</a>
                        <button type="submit" name="delete" class="btn" 
                        onclick="return confirm('delete this product');">delete</button>
                       <a href="read_product.php?post_id=<?= $fetch_products['id']; ?>"
                        class="btn">view </a>
                    </div>
              </form>

                <?php
                    }
                }else{
                    echo '
                      <div class="empty">
                        <p>no product added yet! <br> <a href="add_products.php" style="margin-top:1.5rem;" class="btn">add products</a></p>; 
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