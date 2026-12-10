<?php

    include("../components/connect.php");
    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Read product page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">

    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
   

    <div class="main-container">
        <?php include '../components/admin_header.php'?>
        <section class="company">
            <div class="heading">
                <h1>Company</h1> 
            </div>
            <div class="box-container">
                <form action="" method="post" class="box">
                    <img src="../image/logo.jpg" alt="" class="image">
                        <div class="description">
                            <h2>Company detail</h2>
                            <p>To create "Tasty IceCream," it is essential to have a solid grasp of the ice cream and e-commerce industries. So, we need to assess the state of the Internet today and identify trends, best practices, and roadblocks.
                            "Tasty Ice-cream" is an online shop created to give ice cream lovers a fun and easy way to enjoy their favorite flavors. To accommodate a range of palates and dietary requirements, the website provides a selection of artisanal ice creams,
                            including seasonal specials, vegan and dairy-free options, and unusual flavors. The goal of Tasty Ice-cream is to make it easy for customers to enjoy delectable treats from the comfort of their homes by delivering premium, handcrafted ice cream right to their doors. 
                            </p>
                        </div>     
                </form>
            </div>    
        </section> 
    </div>
    


<!-- sweetalert cdn link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<!-- custom js link -->
<script src="../js/admin_script.js"></script>
<?php include '../components/alert.php'?>
</body>
</html>