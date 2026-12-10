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
    <title>Tasty Ice-Cream - about us page</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <!-- font awesome cdn link -->
    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">

</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <!-- slider -->
    <div class="banner">
        <div class="detail">
        <h1>about us</h1>
        <p >At Tasty Ice Cream , we believe that every scoop tells a story! Founded with a passion for crafting delicious, high-quality ice cream, we bring joy to every bite with our rich, creamy flavors made from the finest ingredients.
        Our journey began with a simple dream—to create ice cream that not only satisfies cravings but also brings people together. Whether it’s our classic flavors or innovative creations, every batch is made with love, ensuring a delightful experience for all ages.
        From farm-fresh dairy to premium fruits, nuts, and chocolates, we take pride in sourcing the best ingredients to deliver an unforgettable taste. Whether you’re indulging in a childhood favorite or trying something new, we promise a moment of happiness in every scoop.
       Join us on this sweet adventure and experience the magic of Tasty Ice Cream — where every flavor is a celebration!</p>
        <span><a href="home.php"><i class=""bx bx-right-arrow-alt></i>about us</a></span>
    </div>
</div>
<div class="chef">
    <div class="box-container">
        <div class="box">
            <div class="heading">
                <span>Alex Doe</span>
                <h1>Masterchef</h1>
            </div>
            <p>Maria is a Roman-born pastry chef who spen 15 years in his city Rome perfeting his craft and exceptional creations. Vestibulum rhoncus ornare tincidunt.Etiam pretium metus sit amet est aliquet vulputate. Fusce et cursus ligula. Sed accumssan dictum porta. Aliquam rutrum ullamcorper velit hendrerit convallis.</p>
            <div class= "flex-btn">
                <a href="" class="btn">explore our menu</a>
                <a href="menu.php" class="btn">visit our shop</a>
            </div>
        </div>
        <div class="box">
            <img src="../image/separator.png" class="img">
        </div>
    </div>
</div>

<div class="story">
    <div class="heading">
        <h1>our story</h1>
        <img src="../image/logo-Photoroom.png" alt="">
    </div>
    <p>At Tasty Ice Cream, our journey began with a simple love for all things sweet and creamy. What started as a small family passion for making homemade ice cream soon turned into a mission—to craft the most delightful frozen treats that bring people together. 
    <br>
    From experimenting with fresh ingredients in our kitchen to perfecting the creamiest textures and most exciting flavors, we’ve always believed that ice cream is more than just a dessert—it’s an experience. Whether it’s a scoop shared on a sunny afternoon, a celebration of a special moment, or a nostalgic taste of childhood, we create flavors that spark joy.
    <br>
    Every batch of Tasty Ice Cream is made with the finest dairy, real fruits, and premium ingredients, ensuring that every spoonful is rich, smooth, and packed with flavor. From classic favorites to unique, bold creations, we’re always innovating to bring you something new and delicious.
    <br>
    Join us in our sweet adventure—because life is simply better with Tasty Ice Cream! 🍦✨</p>
    <a href="menu.php" class ="btn">our services</a>
</div>

<!-- story section end -->
<div class="team">
    <div class="heading">
        <span>our team</span>
        <h1>Quatity & passion with our services</h1>
        <img src="..//image/logo-Photoroom.png" alt="">
        
    </div>
    <div class="box-container">
        <div class="box">
            <img src="../image/an.jpg" class="img">
            <div class="content">
                <h2>TANG SHYE AN</h2>
                <p>Coffee chef</p>
            </div>
        </div>
        <div class="box">
            <img src="../image/yung.jpg" class="img">
            <div class="content">
                <h2>LIM FU YUNG</h2>
                <p>Pastry chef</p>
            </div>
        </div>
        <div class="box">
            <img src="../image/michael.jpg" class="img" >
            <div class="content">
                <h2>Micheal LEE KAR SIANG</h2>
                <p>Coffee chef</p>
            </div>
        </div>
    </div>
</div>
<div class="standers">
    <div class="detail">
        <div class="heading">
            <h1>our standards</h1>
            <img src="../image/logo-Photoroom.png">
        </div>
        <p>Milk ice cream: Must contain at least 5% milk fat by weight.</p>
        <i class="bx bxs-heart"></i>
        <p>Premium ice cream: Must contain 12–14% milk fat.</p>
        <i class="bx bxs-heart"></i>
        <p>Super-premium ice cream: Must contain 14–16% milk fat.</p>
        <i class="bx bxs-heart"></i>
        <p>Modified ice cream: Must contain at least 5% total fat by weight.</p>
        <i class="bx bxs-heart"></i>
        <p>Mixed ice cream must meet the standards for milk or modified ice cream, excluding the weight of fruit and other ingredients.</p>
        <i class="bx bxs-heart"></i>
    </div>
</div>
<div class="mission">
    <div class="box-container">
        <div class="box">
        <div class="heading">
            <h1>our mission</h1>
            <img src="../image/logo-Photoroom.png" alt="">
            </div>
            <div class="detail">
                <div class ="img-box">
                    <img src="../image/chocolate.jpg" alt="">
                </div>
                <div>
                    <h2>mexicon chocolate</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos assumenda nobis animi! Beatae culpa reiciendis saepe ratione voluptatibus aperiam ullam minima. Tempore placeat eaque explicabo? Harum neque quae totam vero.</p>
                </div>
            </div>
            <div class="detail">
                <div class ="img-box">
                    <img src="../image/banner.png" alt="">
                </div>
                <div>
                    <h2>Stawberry</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos assumenda nobis animi! Beatae culpa reiciendis saepe ratione voluptatibus aperiam ullam minima. Tempore placeat eaque explicabo? Harum neque quae totam vero.</p>
                </div>
            </div>
            <div class="detail">
                <div class ="img-box">
                    <img src="../image/vanina.jpg" alt="">
                </div>
                <div>
                    <h2>Vanila</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos assumenda nobis animi! Beatae culpa reiciendis saepe ratione voluptatibus aperiam ullam minima. Tempore placeat eaque explicabo? Harum neque quae totam vero.</p>
                </div>
            </div>    
            <div class="detail">
                <div class ="img-box">
                    <img src="../image/matcha.jpg" alt="">
                </div>
                <div>
                    <h2>Matcha</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quos assumenda nobis animi! Beatae culpa reiciendis saepe ratione voluptatibus aperiam ullam minima. Tempore placeat eaque explicabo? Harum neque quae totam vero.</p>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- custom js link -->
<?php include '../components/footer.php'?>
<script src="../js/user_script.js"></script>
<?php include '../components/alert.php'?>

</body>
</html>
