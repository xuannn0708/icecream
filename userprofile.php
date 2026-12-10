
<?php
    include __DIR__ . '/connect.php';
 
    if(isset($_COOKIE['user_id'])) {
         $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
        header('location:login.php');
    }
 
    $total_orders = 0;
    try {
        $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
        $select_orders->execute([$user_id]);
        $total_orders = $select_orders->rowCount();
    } catch (PDOException $e) {
        error_log('Order count unavailable: ' . $e->getMessage());
    }

    $total_message = 0;
    try {
        $select_message = $conn->prepare("SELECT * FROM `messages` WHERE user_id = ?");
        $select_message->execute([$user_id]);
        $total_message = $select_message->rowCount();
    } catch (PDOException $e) {
        error_log('Message count unavailable: ' . $e->getMessage());
    }
 ?>
 
 <!DOCTYPE html>
 <html>
 <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blue Sky Summer - user profile page</title>
 
    <link rel="stylesheet" type="text/css" href="user_style.css?v=2">
     
 
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
    <?php include __DIR__ . '/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>profile</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>profile</span>
        </div>
    </div>
<section class="profile">
    <div class="heading">
        <h1>profile detail</h1>
    </div>
    <div class="detail">
        <div class="user">
            <img src="../upload_file/<?= $fetch_profile['image']; ?>">
            <h3><?= $fetch_profile['name'];?></h3>
             
            <a href="update.php" class="btn">update profile</a>
        </div>
        <div class="box-container">
            <div class="box">
                    <div class="flex">
                        <i class="bx bxs-folder-minus"></i>
                        <h3><?= $total_orders; ?></h3>
                        <a href="order.php" class="btn">view orders</a>
                    </div>
            </div>
                    <div class="box">
                        <div class="flex">
                            <i class="bx bxs-chat"></i>
                            <h3><?= $total_message; ?></h3>
                            <a href="message.php" class="btn">view message</a>
                        </div>
                    </div>
        </div>
     
    </div>
    </section>    
 
 
 
 
 
   
           <?php include __DIR__ . '/footer.php'; ?>
           <!-- sweetalert cdn link -->
           <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
           <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
 
           <!-- custom js link --->
           <script src="user_script.js"></script>
           
           <?php include __DIR__ . '/alert.php'; ?>
    </body>
</html>
 
