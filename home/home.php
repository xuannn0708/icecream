<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
       
    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - home page</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <!-- font awesome cdn link -->
    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">

</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <!-- slider -->
    <div class ="slider-container">
        <div class="slider">
            <div class="slideBox active">
                <div class="textBox">
                    <h1>We pride ourself on <br>Various Flavors</h1>
                    <a href="../home/menu.php" class="btn">shop now</a>
                </div>
                <div class="imgBox">
                    <img src="../image/pro4.jpg">
                </div>
            </div>
                <div class="slideBox">
                    <div class="textBox">
                        <h1>Cold food is <br>the best food</h1>
                        <a href="../home/menu.php" class="btn">shop now</a>
                    </div>
                    <div class ="imgBox">
                        <img src="../image/slider.jpg">
                    </div>
                </div>
            </div>
            <ul class="controls">
                <li onclick="nextSlide();" class="next"><i class="fa-solid fa-right-long"></i></li>
                <li onclick="prevSlide();" class="prev"><i class="fa-solid fa-left-long"></i></li>
            </ul>
        </div>
        
   

<!-- services -->
        <div class="service">
            <div class="box-container">
                <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="../image/services(0).png" class="img1">

                        </div>
                    </div>
                <div class="detail">
                    <h4>delivery</h4>
                    <span>100% secure</span>
                </div>
            </div>

            <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="../image/services(5).png" class="img1"><!---->
                        </div>
                    </div>
                <div class="detail">
                    <h4>payment</h4>
                    <span>100% secure</span>
                </div>
            </div>

            <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="../image/services(2).png" class="img1"><!---->
                        </div>
                    </div>
                <div class="detail">
                    <h4>support</h4>
                    <span>24*7 hour</span>
                </div>
            </div>


        </div>
    </div>
<!-- categories -->
    <div class="categories">
        <div class="heading">
            <h1>Categories Features</h1>
        </div>

        <div class="box-container">
            <div class="box">
                <img src="../image/pro1.png">
                <a href="menu.php" class="btn">Chocolate</a>
            </div>

            <div class="box">
                <img src="../image/pro1.png">
                <a href="menu.php" class="btn">Coconut</a>
            </div>

            <div class="box">
                <img src="../image/pro1.png">
                <a href="menu.php" class="btn">corn</a>
            </div>

            <div class="box">
                <img src="../image/pro1.png">
                 <a href="menu.php" class="btn">Strawberry</a>
            </div>
        </div>
    </div>

    <!-- promotion -->
        <img src="../image/slider.jpg"  class="menu-banner">
        <div class="promotion">
            <div class="heading">
            <span>Get Promotion !!!</span>
            <h1>The first purchase will give you an extra ice cream</h1>
        </div>

        <div class="box-container">
            <div class="box">
            <img src="../image/vanina.jpg">
            <div class="detail">
                <h1>Natural sweetness</h1>
                <h2>Vaninna</h2>
            </div>
        </div>

            <div class="box">
                <img src="../image/matcha.jpg">
                <div class="detail">
                    <h1>Natural sweetness</h1>
                    <h2>Matcha</h2>
                </div>
            </div>

            <div class="box">
                <img src="../image/strawberry.jpg">
                <div class="detail">
                    <h1>Natural sweetness</h1>
                    <h2>Strawberry</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- usage -->
     <div class="usage">
        <div class="heading">
            <h1>How our work</h1>
        </div>
        <div class="row">
            <div class="box-container">
                <div class="box">
                    <img src="../image/icon0.jpeg" >
                    <div class="detail">
                        <h3>Fresh Ingredients, Every Time</h3>
                        <p>We use only the finest, locally sourced ingredients to craft every scoop</p>
                    </div>
                </div>

                <div class="box">
                    <img src="../image/icon0.jpeg" >
                    <div class="detail">
                        <h3>Crafted with Love</h3>
                        <p>Each batch of ice cream is made with care and passion by our expert team.</p>
                    </div>
                </div>
                
                <div class="box">
                    <img src="../image/icon0.jpeg" >
                    <div class="detail">
                        <h3>Tailored to You </h3>
                        <p>Whether you love classic flavors or want something unique, we customize it just for you.</p>
                    </div>
                </div>
            </div>
                <img src="../image/banner.png" class="divider"> 
                <div class="box-container">
                <div class="box">
                    <img src="../image/icon0.jpeg" >
                    <div class="detail">
                    <h3>Sustainable Practices</h3>
                        <p>We prioritize eco-friendly practices in sourcing, packaging, and serving to reduce our environmental impact.</p>
                     </div>
                </div>
                
                <div class="box">
                    <img src="../image/icon0.jpeg" >
                    <div class="detail">
                    <h3>Committed to Quality </h3>
                        <p>We focus on delivering a delicious, premium ice cream experience that leaves you craving more.</p>
                    </div>
                </div>

                <div class="box">
                    <img src="../image/icon0.jpeg" >
                    <div class="detail">
                   <h3>Fast & Efficient Service</h3>
                        <p>Our team works quickly to serve you, ensuring you get your treat fresh and fast.</p>
                    </div>
                </div> 
            </div>
        </div>
     </div>
    </div>

 



















    
   


<!-- sweetalert cdn link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<!-- custom js link -->
<?php include'../components/footer.php'; ?>
<script src="../js/user_script.js"></script>
<?php include '../components/alert.php'?>

</body>
</html>
