

<?php 
   include ('../components/connection.php');
   // Include the central authentication check
  //include('../components/admin_auth.php');
   session_start();
      $admin_id = $_SESSION['admin_id'];
      if(!isset($admin_id)){
        header('location:login.php');
      }
        // add product in database
        if(!isset($admin_id)){
            header('location: login.php');
        }
        // ADD PRODUCT IN DATABASE
        if(isset($_POST['publish'])){
        $status = 'active';
        $id = unique_id();

        $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
        $price = htmlspecialchars(trim($_POST['price']), ENT_QUOTES, 'UTF-8');
        $content = htmlspecialchars(trim($_POST['content']), ENT_QUOTES, 'UTF-8');
        
        $image = htmlspecialchars(trim($_FILES['image']['name']), ENT_QUOTES, 'UTF-8');
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../images/'.$image;

        $select_image = $conn->prepare("SELECT * FROM `products` WHERE image = ?");
        $select_image->execute([$image]);

        if (!empty($image)){
            if($select_image->rowCount() > 0){
                $warning_msg[] = 'image name repeated';
            }
            elseif($image_size > 2000000){
                $warning_msg[] = 'image size is too large';
            }
            else{
                move_uploaded_file($image_tmp_name, $image_folder);
            }
        } else {
            $image = '';
        }

        if($select_image->rowCount() > 0 && $image != ''){
            $warning_msg[] = 'please rename your image';
        } else {
           $insert_product = $conn->prepare("INSERT INTO `products` (id, admin_id, name, price, image,
            product_detail, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert_product->execute([$id, $admin_id, $name, $price, $image, $content, $status]);

            $success_msg[] = 'Product inserted successfully!';
        }
    }

        // SAVE PRODUCT IN DATABASE as draft
        if(isset($_POST['draft'])){
            $id = unique_id();
            $name = $_POST['name'];
            $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');

            $price = $_POST['price'];
            $price = htmlspecialchars(trim($_POST['price']), ENT_QUOTES, 'UTF-8');

            $content = $_POST['content'];
            $content = htmlspecialchars(trim($_POST['content']), ENT_QUOTES, 'UTF-8');

            $image = $_FILES['image']['name'];
           $image = htmlspecialchars(trim($_FILES['image']['name']), ENT_QUOTES, 'UTF-8');
            $image_size = $_FILES['image']['size'];
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_folder = '../images/'.$image; 
            $select_image = $conn->prepare("SELECT * FROM `products` WHERE image = ?");
            $select_image->execute([$image]);


          if (!empty($image)){
            if($select_image->rowCount() > 0){
               $warning_msg[] = 'image name repeated';

            }
            elseif($image_size > 2000000){

              $warning_msg[] = 'image size is too large';

            }
            else{
              move_uploaded_file($image_tmp_name, $image_folder);
            }
          }else{
            $image = '';
          }
          if($select_image->rowCount() >0 AND $image != ''){
             $warning_msg[] = 'please rename your name';
          }
          else{
            $status = 'deactive';
            $insert_product = $conn->prepare("INSERT INTO `products` (id, admin_id, name, price, image,
             product_detail, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
           $insert_product->execute([$id, $admin_id, $name, $price, $image, $content, $status]);


            $success_msg[] = 'product saced as draft successfully!';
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
    <title>Green Coffee admin panel - add products Page</title>
</head>
<body>
    <?php include('../components/admin_header.php');?>
    <div>
        <div class="main">
          <div class="banner">
            <h1>Add Products</h1>

          </div>
          <div class="title2">
            <a href="dashboard.php">dashboard</a><span>add products</span>

          </div>
           <section class="form-container">
             <h1 class="heading">add products</h1>

             <form action="" method="post" enctype="multipart/form-data">
               <div class="input-field">
                   <label for="">product name <sup>*</sup></label>
                   <input type="text" name="name" maxlength="100" required placeholder="
                   add product name ">
               </div>
               <div class="input-field">
                   <label for="">product price<sup>*</sup></label>
                   <input type="number" name="price" maxlength="100" required placeholder="
                   add product name ">
               </div>
               <div class="input-field">
                   <label for="">product detail<sup>*</sup></label>
                   <textarea name="content" required maxlength="10000" required placeholder="
                   write product description"></textarea>
               </div>
               <div class="input-field">
                   <label for="">product image <sup>*</sup></label>
                   <input type="file" name="image" accept="image/*" required>
                   
               </div>
               <div class="flex-btn">
                   <button type="submit" name="publish" class="btn">publish product</button>
                   <button type="submit" name="draft" class="btn">save as draft </button>
               </div>
             </form>
            
           
           </section>
        </div>
    </div>
  <script type="text/javascript" src="script.js"></script>
  
  <?php include('../components/alert.php');?>
</body>
</html>