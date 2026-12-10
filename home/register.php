<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
       
       
    }
 
    if(isset($_POST['submit'])){
    $id = unique_id();
    $name = $_POST['name'];
 
 
    $email = $_POST['email'];
 
    $password = $_POST['password'];
 
 
    $cpass = $_POST['cpass'];
 
 
    $image = $_FILES['image']['name'];
 
 
 
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $image_size = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_floder = '../upload_file/'.$image;
 
    $select_seller = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $select_seller->execute([$email]);
 
    if($select_seller->rowCount() > 0){
        $warning_msg[] = 'Email Already Exist!';
    }else{
        if($password != $cpass){
            $warning_msg[] = 'Confirm password not correct!';    
        }else{
            $insert_seller =  $conn->prepare("INSERT INTO users  (id, name, email, password, image) VALUES(?, ?, ?, ?, ?)");
            $insert_seller->execute([$id, $name, $email, $cpass, $image]);
            move_uploaded_file($image_tmp_name, $image_floder);
            $success_msg[] = 'New User registered! Please login Now';  
        }
    }
}
?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - register page</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=<?php echo time();?>">
    <!-- font awesome cdn link -->
   
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
 
</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>Register</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>register</span>
        </div>
    </div>
    <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="register">  
            <h3>Register Now</h3>
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>Name</p><span>*</span>
                            <input type="text" name="name" placeholder="Enter Your Name" maxlength="50" required class="box" id="intexr">
                        </div>
                        <div class="input-field">
                            <p>Email</p><span>*</span>
                            <input type="email" name="email" placeholder="Enter Your Email" maxlength="50" required class="box" id="intexr">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>Password</p><span>*</span>
                            <input type="password" name="password" placeholder="Enter Your password" maxlength="50" autocomplete="off" required class="box"  id="intexr">
                        </div>
                        <div class="input-field">
                            <p>Confirm Password</p><span>*</span>
                            <input type="password" name="cpass" placeholder="Confirm Password" maxlength="50"  autocomplete="off" required class="box" id="intexr">
                        </div>
                    </div>  
                </div>
                <div class="input-field">
                    <p>Profile</p><span>*</span>
                    <input type="file" name="image" accept="image/*" required class="box">
                </div>
                <p class="link">Already have an account? <a href="login.php">Login Now</a> </p>
                <div class="btn-between">
                    <input type="submit" name="submit" id="input" value="Register" class="btn">
                    <input type="reset" name="reset" id="input" value="Clear" class="btn">
                </div>
            </form>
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