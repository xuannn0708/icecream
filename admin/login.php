

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Seller registeration page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
</head>
<body>
   
        <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="login">
<?php

    include("../components/connect.php");
    if(isset($_POST['submit'])){
    
        $email = $_POST['email'];
        $password = $_POST['password'];
        $select_seller = $conn->prepare("SELECT * FROM sellers WHERE email = ? AND password = ?");
        $select_seller->execute([$email, $password]);
        $row = $select_seller->fetch(PDO::FETCH_ASSOC);
       
        if($select_seller->rowCount() > 0){
            setcookie('seller_id', $row['id'], time() + 60*60*24*30,);
            header('location:dashboard.php');
        }else{
            echo "<div class='message'>
                <p>Incorrect Email or Password !</p>
                </div><br>";
                echo "<a href=''><button class='btn'>Try agian</button></a>";   
        }

    }else{

?> 
            <h3>Login Now</h3>
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>Email</p><span>*</span>
                            <input type="email" name="email" placeholder="Enter Your Email" maxlength="50" required class="box" id="intexr" id ="password">

                        </div>
                        
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>Password</p><span>*</span>
                            <input type="password" name="password" placeholder="Enter Your password" maxlength="50" autocomplete="off" required class="box" id="intexr" id ="password">
                        </div>
                    </div>   
                </div>
                <p class="link">Do not have an account? <a href="seller_register.php">Register Now</a> </p>
                <div class="btn-between">
                    <input type="submit" name="submit" id="input" value="Login" class="btn">
                    <input type="reset" name="reset" id="input" value="Clear" class="btn">
                </div>
                <?php }?>
            </form>
        </div>

   






















<!-- sweetalert cdn link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<!-- custom js link -->
<script src="../js/javascript.js"></script>
<?php include '../components/alert.php'?>
</body>
</html>