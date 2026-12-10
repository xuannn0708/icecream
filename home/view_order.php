<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
        header('location:login.php');
       
    }
 
    if (isset($_GET['get_id'])) { 
        $get_id = $_GET['get_id']; 
    }else{
    $get_id = '';
    header('location:order.php');
    }

    if (isset($_POST['cancle'])) {
        $update_order = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $update_order->execute(['canceled', $get_id]);
        header('location:order.php');
        }

?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Order Detial</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <!-- font awesome cdn link -->
   
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
 
</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>Order Detial</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Order Detial</span>
        </div>
    </div>

<div class="order-detail">
        <div class="heading">
            <h1>my order detail</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto dolorum deserunt minus veniam tenetur</p>
        </div>
        <div class="box-container">
            <?php
                $grand_total = 0;
                $select_order = $conn->prepare("SELECT * FROM orders WHERE id = ? LIMIT 1");
                $select_order->execute([$get_id]);
                if ($select_order->rowCount() > 0) {
                    while($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)) {
                    $select_product = $conn->prepare("SELECT * FROM product WHERE id = ? LIMIT 1");
                    $select_product->execute([$fetch_order['product_id']]);
                        if ($select_product->rowCount() > 0) {
                            while($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC)) {
                            $sub_total = ($fetch_order ['price']* $fetch_order['qty']);
                            $grand_total += $sub_total;
            ?>   
            <div class="box">
                <div class="col">
                    <p class="title"> <i class="bx bxs-calendar-alt"></i><?= $fetch_order ['date'];?></p>
                    <img src="../upload_file/<?= $fetch_product['image']; ?>" class="image">
<p class="price">RM<?= $fetch_product['price']; ?></p>
<h3 class="name"><?= $fetch_product['name']; ?></h3>
<p class="grand-total">total amount payable : <span>RM<?= $grand_total; ?> </span></p>
</div>
<div class="col">
<p class="title">billing address</p>
<p class="user"><i class="fa-solid fa-person"></i><?= $fetch_order['name' ]; ?></p>
<p class="user"><i class="fa-solid fa-phone"></i><?= $fetch_order['number']; ?></p>
<p class="user"><i class="fa-solid fa-envelope"></i><?= $fetch_order ['email']; ?></p>
<p class="user"><i class="fa-solid fa-location-crosshairs"></i><?= $fetch_order ['address'];
?></p>
<p class="status" style="color: <?php if($fetch_order['status'] == 'Completed') { echo "green"; } elseif ($fetch_order['status'] == 'canceled') {echo "red"; }else {echo "orange"; } ?>"><?= $fetch_order['status']; ?></p>
<?php if($fetch_order ['status']=='canceled'){ ?>
<a href="checkout.php?get_id=<?= $fetch_product['id']; ?>" class="btn" style="line-height: 3;" >order again</a>
<?php }else{ ?>
<form action="" method="post">
<button type="submit" name="cancle" class="btn" onclick="return confirm(
'do you want to cancle this product');">cancle</button>
</form>
<?php } ?>
</div>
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
