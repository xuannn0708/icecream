<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }
    //sending message
    if (isset($_POST['send_message'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];
 
        $verify_message = $conn->prepare("SELECT * FROM `message` WHERE user_id = ? AND name=? AND email = ? AND subject = ? AND message = ?");
        $verify_message->execute([$user_id, $name, $email, $subject, $message]);
 
        if($verify_message->rowCount() > 0){
            $warning_msg[] = 'message already exist';
        }else{
            $insert_message = $conn->prepare("INSERT INTO `message` (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
            $insert_message->execute([$user_id, $name, $email, $subject, $message]);
            $success_msg[] = 'message sent successfully';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Contact Us page</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <!-- font awesome cdn link -->
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>Contact Us</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Contact Us</span>
        </div>
    </div>
   <div class="services">
        <div class="heading">
            <h1>Our Services</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
        </div>
        <div class="box-container">
            <div class="box">
                <img src="../image/services(0).png" >
                <div>
                    <h1>free delivery</h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi velit, vitae temporibus nulla culpa ratione.</p>
                </div>
            </div>
            <div class="box">
                <img src="../image/services(2).png" >
                <div>
                    <h1>20 hour customer service</h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi velit, vitae temporibus nulla culpa ratione.</p>
                </div>
            </div>
            <div class="box">
                <img src="../image/services(5).png" >
                <div>
                    <h1>Multiple payment methods </h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi velit, vitae temporibus nulla culpa ratione.</p>
                </div>
            </div>
        </div>
   </div>
 
     <div class="form-container">
            <h1>Leave us a message</h1>
            <p>give a suggestion for us to improve our services</p>
       
        <form action="" method="post" class="register">
            <div class="input-field">
                <label>name <sup>*</sup></label>
                <input type="text" name="name" required placeholder="Enter your name" class="box">
            </div>
            <div class="input-field">
                <label>email <sup>*</sup></label>
                <input type="email" name="email" required placeholder="Enter your email" class="box">
            </div>
            <div class="input-field">
                <label>subject <sup>*</sup></label>
                <input type="text" name="subject" required placeholder="Enter your subject" class="box">
            </div>
            <div class="input-field">
                <label>message <sup>*</sup></label>
                <textarea name="message" cols="30" rows="10" required placeholder="" class="box"></textarea>
            </div>
            <button type="submit" name="send_message" class="btn">send message</button>
        </form>
    </div>
 
    <div class="address">
        <div class="heading">
            <h1>our Contact information</h1>
            <p>give a suggestion for us to improve our services</p>
        </div>
 
        <div class="box-container">
            <div class="box">
                <div>
                    <h4><i class="fa-solid fa-location-dot"></i> address</h4>
                    <p>88 taman bukit gosong <br>cheras,56100 kuala lumpur</p>
                </div>
            </div>
 
            <div class="box">
                <div>
                <h4><i class="fa-solid fa-phone"></i> phone number</h4>               
                <p>1139815715</p>
                <p>1139815888</p>
                </div>
            </div>
            <div class="box">
                
                <div>
                    <h4><i class="fa-solid fa-envelope"></i> email</h4>
                    <p>456@gmail.com</p>
                    <p>12345@gmail.com</p>
                </div>
            </div>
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
