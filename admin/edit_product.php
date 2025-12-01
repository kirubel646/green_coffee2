<?php 
   include ('../components/connection.php');
   // Include the central authentication check
  //include('../components/admin_auth.php');
   session_start();
      $admin_id = $_SESSION['admin_id'];
      if(!isset($admin_id)){
        header('location:login.php');
      }
      // update product
      if(isset($_POST['update'])){

         $post_id = $_GET['id'];
         
          $id = unique_id();

          $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
          $price = htmlspecialchars(trim($_POST['price']), ENT_QUOTES, 'UTF-8');
          $content = htmlspecialchars(trim($_POST['content']), ENT_QUOTES, 'UTF-8');
          $status = htmlspecialchars(trim($_POST['status'] ?? ''), ENT_QUOTES, 'UTF-8');

          $image = htmlspecialchars(trim($_FILES['image']['name']), ENT_QUOTES, 'UTF-8');
          
            
          
          // update product

         $update_product = $conn->prepare("UPDATE `products` SET name = ?, price = ?, product_detail = ?, status = ?, image = ? WHERE id = ?");
         $update_product->execute([$name, $price, $content, $status, $image, $post_id]);
         $success_msg[] = 'product updated';
         $old_image = $_POST['old_name'];
         $image_size = $_FILES['image']['size'];
         $image_tmp_name = $_FILES['image']['tmp_name'];
         $image_folder = '../images/'.$image;

         $select_image = $conn->prepare("SELECT * FROM `products` where image = ?");
         $select_image-> execute([$image]);

         if(!empty($image)){

            if ($image_size > 2000000){
              $warning_msg[] = 'image size is to large';
            }elseif($select_image->rowCount() > 0 AND $image != ''){
              
              $warning_msg[] = 'please rename your image';
            }
            else{
              $update_image = $conn->prepare("UPDATE `products` SET image = ?
              where id = ?");

              $update_image->execute([$image,$post_id]);

              move_uploaded_file($image_tmp_name, $image_folder);

              if($old_image != $image AND $old_image !=''){

                unlink('../images/'.$old_image);
              }
              $success_msg[] = 'image updated';

            }
         }
        
      }
    
      // delete product
      if(isset($_POST['delete'])){
           $p_id = $_POST['product_id'];
           $p_id = htmlspecialchars($_POST['product_id'], ENT_QUOTES, 'UTF-8');

           $delete_image = $conn->prepare("SELECT * FROM `products` WHERE id = ? ");
           $delete_image->execute([$p_id]);
           

           $fetch_delete_image = $delete_image->fetch(PDO::FETCH_ASSOC);

           if($fetch_delete_image['image'] != '')
           {
             unlink('../images/'.$fetch_delete_image['image']);

           }
           $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ? ");
           $delete_product->execute([$p_id]);
           header('location:viw_product.php');
      }    
      

      ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css">
   <link rel="stylesheet" type="text/css" href="admin_style.css?v=<?php echo time();?>">
    <title>Green Coffee admin panel - edit product Page</title>
</head>
<body>
    <?php include('../components/admin_header.php');?>
    <div>
        <div class="main">
          <div class="banner">
            <h1>edit product</h1>

          </div>
          <div class="title2">
            <a href="dashboard.php">dashboard</a><span>/ edit products</span>

          </div>
           <section class="edit-post">
             <h1 class="heading">edit product</h1>
                <!-- #region -->
                 <?php
                   $post_id = $_GET['id'];
                    $select_product = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
                    $select_product->execute([$post_id]);

                    if($select_product->rowCount() > 0)
                    {
                        while($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC))
                            {
                                
                           
                 
                 ?>
                 <div class="form-container">
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="old_name" value="<?= $fetch_product['image']; ?>">
                        <input type="hidden" name="product_id" value="<?= $fetch_product['id']; ?>">
                         
                      <div class="input-field">
                            <label for="">update status</label>


                            <select name="status">
                                <option selected disabled value="<?= $fetch_product['status'] ?>"><?= $fetch_product['status'] ?></option>
                                <option value="active">active</option>
                                
                                <option value="deactive">deactive</option>
                            </select>
                         </div>

                         <div class="input-field">
                            <label for="">product name</label>
                            <input type="text" name="name" value="<?= $fetch_product['name']; ?>">
                         </div>

                         <div class="input-field">
                            <label for="">product price</label>
                            <input type="number" name="price" value="<?= $fetch_product['price']; ?>">
                         </div>

                         <div class="input-field">
                            <label for="">product description</label>
                            <textarea name="content"><?= $fetch_product['product_detail']; ?></textarea>
                         </div>

                         <div class="input-field">
                            <label for="">product image</label>
                            <input type="file" name="image" accept="image/*">
                            <img src="../images/<?= $fetch_product['image']; ?>" alt="">
                         </div>

                      <div class="flex-btn">
                        <button type="submit" name="update" class="btn">update product</button>
                        <a href="view_product.php" class="btn">Go Back</a>
                         
                        <button type="submit" name="delete" class="btn">delete product</button>
                      </div>

                    </form>

                 </div>
                 <?php 
                
                    }
                        }else{
                            echo '
                            <div class="empty">
                                <p>no product added yet! <br> <a href="add_products.php" style="margin-top:1.5rem;" class="btn">add products</a></p>  
                            </div>';
                        }
                ?>
           
           </section>
        </div>
    </div>
  <script type="text/javascript" src="script.js"></script>
  
  <?php include('../components/alert.php');?>
</body>
</html>