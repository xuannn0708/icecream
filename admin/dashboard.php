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
    <title>Tasty Ice-Cream - Seller dashboard page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <!-- font awesome cdn link -->
    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
   

    <div class="main-container">
        <?php include '../components/admin_header.php'?>
         <section class="dashboard">
            <div class="heading">
                <h1>Dashboard</h1> 
            </div>
            <div class="box-container">
                <div class="box">
                    <h3>Welcome!</h3>
                    <p><?= $fetch_profile['name']; ?></p>
                    <a href="update.php" class="btn">Update Profile</a>
                </div>
                <div class="box">
                    <?php
                        $select_message = $conn->prepare("SELECT * FROM message");
                        $select_message->execute();
                        $number_of_msg = $select_message->rowCount();
                    ?>
                    <h3><?= $number_of_msg; ?></h3>
                    <p>message</p>
                    <a href="admin_message.php" class="btn">See message</a>
                </div>
                <div class="box">
                    <?php
                        $select_product = $conn->prepare("SELECT * FROM product where seller_id = ?");
                        $select_product->execute([$seller_id]);
                        $number_of_product = $select_product->rowCount();
                    ?>
                    <h3><?= $number_of_product; ?></h3>
                    <p>Total Product</p>
                    <a href="add_products.php" class="btn">Add Product</a>
                </div>
                <div class="box">
                    <?php
                        $select_active_product = $conn->prepare("SELECT * FROM product where seller_id = ? AND status = ?");
                        $select_active_product->execute([$seller_id, 'active']);
                        $number_of_active_product = $select_active_product->rowCount();
                    ?>
                    <h3><?= $number_of_active_product; ?></h3>
                    <p>Total Active Product</p>
                    <a href="view_product.php" class="btn">Active Product</a>
                </div>
                <div class="box">
                    <?php
                        $select_deactive_product = $conn->prepare("SELECT * FROM product where seller_id = ? AND status = ?");
                        $select_deactive_product->execute([$seller_id, 'deactive']);
                        $number_of_deactive_product = $select_deactive_product->rowCount();
                    ?>
                    <h3><?= $number_of_deactive_product; ?></h3>
                    <p>Total Deactive Product</p>
                    <a href="view_product.php" class="btn">Deactive Product</a>
                </div>
                <div class="box">
                    <?php
                        $select_orders = $conn->prepare("SELECT * FROM orders where seller_id = ?");
                        $select_orders->execute([$seller_id]);
                        $number_of_orders = $select_orders->rowCount();
                    ?>
                    <h3><?= $number_of_orders; ?></h3>
                    <p>Total order placed</p>
                    <a href="admin_order.php" class="btn">Total orders</a>
                </div>
                <div class="box">
                    <?php
                        $select_confirm_orders = $conn->prepare("SELECT * FROM orders where seller_id = ? AND status = ?");
                        $select_confirm_orders->execute([$seller_id, 'Completed']);
                        $number_of_confirm_orders = $select_confirm_orders->rowCount();
                    ?>
                    <h3><?= $number_of_confirm_orders; ?></h3>
                    <p>Total confirm orders</p>
                    <a href="admin_order.php" class="btn">Confirm orders</a>
                </div>
                <div class="box">
                    <?php
                        $select_canceled_orders = $conn->prepare("SELECT * FROM orders where seller_id = ? AND status = ?");
                        $select_canceled_orders->execute([$seller_id, 'canceled']);
                        $number_of_canceled_orders =$select_canceled_orders->rowCount();
                    ?>
                    <h3><?= $number_of_canceled_orders; ?></h3>
                    <p>Total cancel orders</p>
                    <a href="admin_order.php" class="btn">cancel orders</a>
                </div>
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