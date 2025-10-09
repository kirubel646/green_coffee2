<?php
session_start(); // Start session early at the top!
include('../components/connection.php');

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

}else{
    $user_id = '';
}

if(isset($_POST['logout'])){
     session_destroy();
     header("location: login.php");
}

?>

<style type="text/style" href="style.css">
    <?php include('style.css'); ?>
</style>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style2.css">
    <!--<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">-->
    <link href='boxicons.min.css' rel='stylesheet'>

    <title>Green Coffee - home page</title>
</head>
<body>
    <?php include('../components/header.php') ;?>
    <div class="main">
       
        <section class="home-section">
      <div class="slider">
       <div class="slider_slider slide1">
                <div class="overlay"></div>
                <div class="slide-detail">
                    <h1>well come to my shop</h1>

                    <p>treyagul.as/ilWOEPFJ:sdankl/iefowq;iguuiofqo;ouu;fogq;u;ioq;uuuhqgouqq;oriebvq;i;vo;iqqqq'iq</p>
                    <a href="view_products.php" class="btn">shop now</a>
                </div>
                <div class="hero-dec-top"></div>
                <div class="hero-dec-bottom"></div>
             </div>

             <!--slide end-->

       <div class="slider_slider slide2">
                <div class="overlay"></div>
                <div class="slide-detail">
                    <h1>well come to my shop</h1>

                    <p>treyagul.as/ilWOEPFJ:sdankl/iefowq;iguuiofqo;ouu;fogq;u;ioq;uuuhqgouqq;oriebvq;i;vo;iqqqq'iq</p>
                    <a href="viw_products.php" class="btn">shop now</a>
                </div>
                <div class="hero-dec-top"></div>
                <div class="hero-dec-bottom"></div>
             </div>
         <!-- slide end-->
          <!--slide end-->

       <div class="slider_slider slide3">
                <div class="overlay"></div>
                <div class="slide-detail">
                    <h1>well come to my shop</h1>

                    <p>treyagul.as/ilWOEPFJ:sdankl/iefowq;iguuiofqo;ouu;fogq;u;ioq;uuuhqgouqq;oriebvq;i;vo;iqqqq'iq</p>
                    <a href="viw_products.php" class="btn">shop now</a>
                </div>
                <div class="hero-dec-top"></div>
                <div class="hero-dec-bottom"></div>
             </div>
             <!--slide end-->

             <div class="slider_slider slide4">
                <div class="overlay"></div>
                <div class="slide-detail">
                    <h1>well come to my shop</h1>

                    <p>treyagul.as/ilWOEPFJ:sdankl/iefowq;iguuiofqo;ouu;fogq;u;ioq;uuuhqgouqq;oriebvq;i;vo;iqqqq'iq</p>
                    <a href="viw_products.php" class="btn">shop now</a>
                </div>
                <div class="hero-dec-top"></div>
                <div class="hero-dec-bottom"></div>
             </div>
             <!--slide end-->

             <div class="slider_slider slide5">
                <div class="overlay"></div>
                <div class="slide-detail">
                    <h1>well come to my shop</h1>

                    <p>treyagul.as/ilWOEPFJ:sdankl/iefowq;iguuiofqo;ouu;fogq;u;ioq;uuuhqgouqq;oriebvq;i;vo;iqqqq'iq</p>
                    <a href="view_products.php" class="btn">shop now</a>
                </div>
                <div class="hero-dec-top"></div>
                <div class="hero-dec-bottom"></div>
             </div>
             <!--slide end-->
             <div class="left-arrow"><i class="bx bxs-left-arrow"></i></div>
             <div class="right-arrow"><i class="bx bxs-right-arrow"></i></div>
        </div>
        <!-- home slider end-->
        </section>
        <!-- home slider end-->
        <section class="thumb">
            <div class="box-container">
                <div class="box">
                    <img src="../images/djimmah green coffee.jpg" alt="">
                    <h3>Djimma Green  Coffee</h3>
                    <p>treyagul:
                        sdankl/
                        ofqo;ouu; 
                        uuuhqgouqq;ori
                        ebvq;i;vo;</p>
                     <i class="bx bx-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="../images/washed yirgacheffe green coffee.jpg" alt="">
                    <h3>Yirgacheffee Green  Coffee</h3>
                    <p>treyagul:
                        sdankl/
                        ofqo;ouu; 
                        uuuhqgouqq;ori
                        ebvq;i;vo;</p>
                     <i class="bx bx-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="../images/wombera.jpg" alt="">
                    <h3> Wombera Green Coffee</h3>
                    <p>treyagul:
                        sdankl/
                        ofqo;ouu; 
                        uuuhqgouqq;ori
                        ebvq;i;vo;</p>
                     <i class="bx bx-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="../images/kennisa.jpg" alt="">
                    <h3>Wolega Green  Coffee</h3>
                    <p>treyagul:
                        sdankl/
                        ofqo;ouu; 
                        uuuhqgouqq;ori
                        ebvq;i;vo;</p>
                     <i class="bx bx-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="../images/yirgacheffe green coffee.jpg" alt="">
                    <h3>keffa Green  Coffee</h3>
                    <p>treyagul:
                        sdankl/
                        ofqo;ouu; 
                        uuuhqgouqq;ori
                        ebvq;i;vo;</p>
                     <i class="bx bx-chevron-right"></i>
                </div>
                <div class="box">
                    <img src="../images/natural.jpg" alt="">
                    <h3>Wolega Green  Coffee</h3>
                    <p>treyagul:
                        sdankl/
                        ofqo;ouu; 
                        uuuhqgouqq;ori
                        ebvq;i;vo;</p>
                     <i class="bx bx-chevron-right"></i>
                </div>
            </div>
         </section>

         <section class="container">
            <div class="box-container">
                <div class="box">
                    <img src="../images/about-us.jpg" alt="">
                </div>
                <div class="box">
                    <img src="../images/download.png" alt="">
                    <span>healthy coffee</span>
                    <h1>save up
                         to 50% 
                        off</h1>
                    <p>this is healthy 
                        coffee 
                         found in ethiopia
                        
                    </p>
                </div>
            </div>
         </section>

         <section class="shop">
            <div class="title">
                <img src="../images/download.png" alt="">
                <h1>trending products</h1>
            </div>
            <div class="row">
                <img src="../images/about.jpg" alt="">
                <div class="row-detail">
                    <img src="../images/basil.jpg" alt="">                   
                    <div class="top-footer">
                        <h1>a cup of green coffee makes you healthy</h1>
                    </div>
                </div>
            </div>

        <div class=" box-container">
            <div class="box">
                    <img src="../images/card.jpg" alt="">
                    <a href="view_products.php" class="btn">shop now</a>
            </div>

            <div class="box">
                    <img src="../images/card0.jpg" alt="">
                    <a href="view_products.php" class="btn">shop now</a>
            </div>
            <div class="box">
                     <img src="../images/card1.jpg" alt="">
                     <a href="view_products.php" class="btn">shop now</a>
            </div>

            <div class="box">
                     <img src="../images/card2.jpg" alt="">
                     <a href="view_products.php" class="btn">shop now</a>
            </div>

            <div class="box">
                     <img src="../images/10.jpg" alt="">
                     <a href="view_products.php" class="btn">shop now</a>
            </div>
            <div class="box">
                     <img src="../images/6.webp" alt="">
                     <a href="view_products.php" class="btn">shop now</a>
            </div>
        </div>
         </section>
         <section class="shop-catagory">
            <div class="box-container">
                <div class="box">
                  <img src="../images/6.jpg" alt="">
                  <div class="detail">
                    <span>BIG OFFERS</span>
                    <h1>Extra 15% off</h1>
                    <a href="view_products.php" class="btn">shop now</a>

                  </div>
                </div>


                <div class="box">
                  <img src="../images/7.jpg" alt="">
                  <div class="detail">
                    <span>new in taste</span>
                    <h1>coffee house</h1>
                    <a href="view_products.php" class="btn">shop now</a>

                  </div>
                </div>
            </div>
         </section>
         <section class="services">
            <div class="box-container">
              <div class="box">
                <img src="../images/icon2.png" alt="">
                <div class="detail">
                   <h3>great savings</h3>
                   <p>save big every order</p>

                </div>
              </div>

              <div class="box">
                <img src="../images/icon1.png" alt="">
                <div class="detail">
                   <h3>24*7 support</h3>
                   <p>one-on-one support</p>

                </div>
              </div>
              <div class="box">
                <img src="../images/icon0.png" alt="">
                <div class="detail">
                   <h3>gift vouchers</h3>
                   <p>vouchers on every festivals</p>
                </div>
              </div>
              <div class="box">
                <img src="../images/icon.png" alt="">
                <div class="detail">
                   <h3>worldwide delivery</h3>
                   <p>dropship worldwide</p>
                </div>
              </div>
            </div>
         </section>

         <section class="brand">
            <div class="box-container">
                <div class="box">
                    <img src="../images/brand (1).jpg" alt="">
                </div>

                <div class="box">
                    <img src="../images/brand (2).jpg" alt="">
                </div>

                <div class="box">
                    <img src="../images/brand (3).jpg" alt="">
                </div>

                <div class="box">
                    <img src="../images/brand (4).jpg" alt="">
                </div>

                <div class="box">
                    <img src="../images/brand (5).jpg" alt="">
                </div>
            </div>
         </section>

         <?php include('../components/footer.php') ;?>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
     
    <?php include('../components/alert.php') ;?>

    
</body>
</html