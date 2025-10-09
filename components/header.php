


<header class="header">
 
  <link rel="stylesheet" href="style.css">
       <link rel="stylesheet" href="style.css">
     <!-- Include this in your <head> to enable boxicons -->

    <div class="flex">
        <a href="home.php" class="logo">
        <img src="images/logo.jpg" alt=""></a>
        <nav class="navbar">
          <a href="home.php">home</a>
           <a href="view_products.php">products</a>
           <a href="order.php">Orders</a>
           <a href="about.php">about us</a>
           <a href="contact.php">contact us</a>
        </nav>
        <div class="icons">
            <i class="bx bxs-user" id="user-btn"></i>

            <?php 
                $count_wishlist_items = $conn->prepare("SELECT *FROM `wishlist` where user_id = ?");
                $count_wishlist_items->execute([$user_id]);
                $total_wishlist_items = $count_wishlist_items->rowCount(); 
                ?>
            <a href="wishlist.php" class="cart-btn"><i class="bx bx-heart"></i><sup><?=$total_wishlist_items; ?></sup></a>

             <?php 
                $count_cart_items = $conn->prepare("SELECT *FROM `cart` where user_id = ?");
                $count_cart_items->execute([$user_id]);
                $total_cart_items = $count_cart_items->rowCount(); 
                ?>


            <a href="cart.php" class="cart-btn"><i class="bx bx-cart-download"></i><sup><?=$total_cart_items; ?></sup></a>
             <i class="bx bx-list-plus" id="menu-btn" style="font-size: 2rem;"></i>
          <div class="user-box">
            <?php if(isset($_SESSION['user_id'])): ?>
                <p>username : <span><?php echo $_SESSION["user_name"]; ?></span></p>
                <p>email : <span><?php echo $_SESSION["user_email"]; ?></span></p>
                <form action="" method="post">
                  <button type="submit" class="logout-btn" name="logout">log out</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="btn"> login</a>
                <a href="register.php" class="btn"> register</a>
            <?php endif; ?>
        </div>

        </div>
    </div>
</header>

<body>
   <script src="..user_page/script.js"></script>
</body>

