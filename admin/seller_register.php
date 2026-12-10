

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
            <form action="" method="post" enctype="multipart/form-data" class="register">
            <?php

            include("../components/connect.php");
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

            $select_seller = $conn->prepare("SELECT * FROM sellers WHERE email = ?");
            $select_seller->execute([$email]);
       
            if($select_seller->rowCount() > 0){
                // $warning_msg[] = 'Email Already Exist!';
                echo"<div class= 'message'>
                    <p>Email Already Exist !</p>
                    </div> <br>";
                echo "<a href='#'><button class='btn'>Try agian</button></a>";
           
            }else{
                if($password != $cpass){
                //$warning_msg[] = 'Confirm password not correct!';
                echo"<div class= 'message'>
                <p>Password or Confirm Password not matched !</p>
                </div> <br>";
            echo "<a href='#'><button class='btn'>Try agian</button></a>";
                
            }else{
                $insert_seller =  $conn->prepare("INSERT INTO sellers (id, name, email, password, image) VALUES(?, ?, ?, ?, ?)");
                $insert_seller->execute([$id, $name, $email, $cpass, $image]);
                move_uploaded_file($image_tmp_name, $image_floder);
                // $success_msg[] = 'New Seller registered! Please login Now';  
                echo "<div class= 'message'>
                <p>Register Successfully !</p>
                </div> <br>";
                echo "<a href='login.php'><button class='btn'>Login Now</button></a>";
            }
        }

    }else{

?>    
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