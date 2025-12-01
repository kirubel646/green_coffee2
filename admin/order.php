<?php 
   include ('../components/connection.php');
   session_start();
      $admin_id = $_SESSION['admin_id'];
      if(!isset($admin_id)){
        header('location:login.php');
      }

      // delete order
      if(isset($_POST['delete_order'])){
           $order_id = $_POST['order_id'];
           $order_id = htmlspecialchars($_POST['order_id'], ENT_QUOTES, 'UTF-8');

          $verify_delete = $conn->prepare("SELECT *FROM `orders` where id = ?");
          $verify_delete->execute([$order_id]);

          if($verify_delete->rowCount() > 0){
            $delete_order = $conn->prepare("DELETE FROM `orders` where id = ?");
            $delete_order->execute([$order_id]);

            $success_msg[] = 'order deleted';
          }
          else{
            $warning_msg[] = 'order already deleted ';
          }
      }
      // update order
            if(isset($_POST['update_order'])){
          $order_id = isset($_POST['order_id']) ? htmlspecialchars($_POST['order_id'], ENT_QUOTES, 'UTF-8') : '';

          if(isset($_POST['update_payment']) && $_POST['update_payment'] !== '') {
              $update_payment = htmlspecialchars($_POST['update_payment'], ENT_QUOTES, 'UTF-8');

              $update_pay = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
              $update_pay->execute([$update_payment, $order_id]);

              $success_msg[] = 'Order updated successfully.';
          } else {
              $warning_msg[] = 'Please select a valid payment status.';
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
    <title>Green Coffee admin panel - order placed Page</title>
</head>
<body>
    <?php include('../components/admin_header.php');?>
    <div>
        <div class="main">
          <div class="banner">
            <h1>order placed</h1>

          </div>
          <div class="title2">
            <a href="dashboard.php">dashboard</a><span> / order placed</span>

          </div>
           <section class="order-container">
             
                <?php
                  $status_filter = isset($_GET['status']) ? htmlspecialchars($_GET['status'], ENT_QUOTES, 'UTF-8') : 'all';
                  $sql_where = '';
                  $params = [];
                  $heading_text = 'total orders placed';

                  if ($status_filter == 'pending') {
                      $sql_where = ' WHERE status = ?';
                      $params = ['pending'];
                      $heading_text = 'pending orders';
                  } elseif ($status_filter == 'canceled') {
                      $sql_where = ' WHERE status = ?';
                      $params = ['canceled'];
                      $heading_text = 'canceled orders';
                  }

                  $select_orders = $conn->prepare("SELECT * FROM `orders`" . $sql_where);
                  $select_orders->execute($params);
                ?>
                <h1 class="heading"><?= $heading_text ?></h1>
             <div class="box-container">
                <?php

                  if($select_orders->rowCount() > 0){
                     while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
                      
                      ?>
                      <div class="box">
                        <div class="status" style="color: <?php if($fetch_orders['status'] == 'in progress')
                          {
                            echo "green";
                          }else{
                             echo "red";
                          } ?>"><?= $fetch_orders['status'];?>

                        </div>
                          <div class="detail">
                            <p>user name: <span><?= $fetch_orders['name'];?></span></p>
                            <p>user id: <span><?= $fetch_orders['id'];?></span></p>
                            <p>placed on: <span><?= $fetch_orders['date'];?></span></p>
                            <p> user number: <span><?= $fetch_orders['number'];?></span></p>
                            <p>user email: <span><?= $fetch_orders['email'];?></span></p>
                            <p>total price: <span><?= $fetch_orders['price'];?></span></p>
                            <p>method: <span><?= $fetch_orders['method'];?></span></p>
                            <p>address: <span><?= $fetch_orders['address'];?></span></p>
                          </div>

                          <form action="" method="post">
                            <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">

                            <select name="update_payment">
                               <option disabled selected value=""><?= $fetch_orders['payment_status']; 
                               ?></option>
                               <option value="pending">pending</option>
                               <option value="complete">complete</option>
                            </select>
                            <div class="flex-btn">
                              <button type="submit" name="update_order" class="btn">
                                update payment
                              </button>
                              <button type="submit" name="delete_order" class="btn">
                                delete payment
                              </button>


                            </div>

                          </form>

                      </div>
                   <?php 
                    
                     }
                    }else{
                        echo '
                          <div class="empty">
                            <p>no order takes placed yet</p> 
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