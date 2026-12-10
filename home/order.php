<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
        header('location:login.php');
    }
 
   
?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Order Page</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <!-- font awesome cdn link -->
   
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
 
</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>My Orders</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>My Orders</span>
        </div>
    </div>
    <div class="orders">
        <div class="heading">
            <h1>my orders</h1>
        </div>
        <div class="box-container">
            <?php
                $select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY date DESC");
                $select_orders->execute([$user_id]);
                if ($select_orders->rowCount() > 0) {
                    while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                        $product_id = $fetch_orders['product_id'];
                        $select_products = $conn->prepare("SELECT * FROM product WHERE id = ?");
                        $select_products->execute([$product_id]);
                        if ($select_products->rowCount() > 0) {
                            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {

            ?>
            <div class="box" <?php if($fetch_orders['status'] == 'canceled') {echo 'style =
                "border: 2px solid red"';} ?>>
                <a href="view_order.php?get_id=<?= $fetch_orders['id']; ?>">
                <img src="../upload_file/<?= $fetch_products['image'] ?>" class="image">
                <div class="content">
                    <p class="date"> <i class="bx bxs-calender-alt"></i> <?= $fetch_orders['date'];?></p>

                    <div class="row">
                        <h3 class="name"><?= $fetch_products['name'] ?></h3>
                        <p class="price">Price: RM<?= $fetch_products['price'] ?></p>
                        <p class="status" style="color: <?php if($fetch_orders['status'] == 'Completed'){echo "green"; } elseif ($fetch_orders['status'] == 'canceled') {echo "red" ;}else{echo "orange";} ?>"><?= $fetch_orders['status']; ?></p>
                    </div>
                </div>
                </a>
        </div>
<?php
            }
        }
    }
}else{
        echo '<p class="empty">no order take placed yet</p>';
}
?>
</div>   
</div>  
   
 
 
 
<!-- sweetalert cdn link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
 
<!-- custom js link -->
<?php include('../components/footer.php')?>
<script src="../js/user_script.js"></script>
<?php include '../components/alert.php'?>
 
</body>
</html>
