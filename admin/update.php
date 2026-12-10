<?php

    include("../components/connect.php");
    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }

    if (isset($_POST['submit'])) {
        // Fetch seller details
        $select_seller = $conn->prepare("SELECT * FROM sellers WHERE id = ?");
        $select_seller->execute([$seller_id]);
        $fetch_seller = $select_seller->fetch(PDO::FETCH_ASSOC);
    

    
        $prev_pass = $fetch_seller['password'];
        $prev_image = $fetch_seller['image'];
    
        // Initialize message arrays
        $warning_msg = [];
        $success_msg = [];
    
        // Update name
        $name = trim($_POST['name']);
        if (!empty($name)) {
            $update_name = $conn->prepare("UPDATE sellers SET name = ? WHERE id = ?");
            $update_name->execute([$name, $seller_id]);
            $success_msg[] = 'Username updated successfully';
        }
    
        // Update email
        $email = trim($_POST['email']);
        if (!empty($email)) {
            $select_email = $conn->prepare("SELECT * FROM sellers WHERE email = ? AND id != ?");
            $select_email->execute([$email, $seller_id]);
    
            if ($select_email->rowCount() > 0) {
                $warning_msg[] = 'Email already exists!';
            } else {
                $update_email = $conn->prepare("UPDATE sellers SET email = ? WHERE id = ?");
                $update_email->execute([$email, $seller_id]);
                $success_msg[] = 'Email updated successfully';
            }
        }
    
        // Update image
        if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
            $ext = pathinfo($image, PATHINFO_EXTENSION);
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_folder = '../upload_file/' . $image;
    
            if (move_uploaded_file($image_tmp_name, $image_folder)) {
                $update_image = $conn->prepare("UPDATE sellers SET image = ? WHERE id = ?");
                $update_image->execute([$image, $seller_id]);
    
                $success_msg[] = 'Image updated successfully';
            } else {
                $warning_msg[] = 'Failed to upload the image.';
            }
        }
        // Update password
        $old_pass = htmlspecialchars(trim($_POST['password']));
        $new_pass = htmlspecialchars(trim($_POST['new_pass']));
        $cpass = htmlspecialchars(trim($_POST['cpass']));
        
        
        if (!empty($old_pass)) {
            // Verify if the old password matches the hashed password in the database
            if (password_verify($old_pass, $prev_pass)) {
            } elseif ($new_pass !== $cpass) {
                $warning_msg[] = 'New password and confirm password do not match.';
            } else {
                // Update the password in the database
                $update_pass = $conn->prepare("UPDATE sellers SET password = ?");
                $update_pass->execute([$cpass,]);
        
                // Check if the password update was successful
                if ($update_pass->rowCount() > 0) {
                    $success_msg[] = 'Password updated successfully.';
                } else {
                    $warning_msg[] = 'Failed to update password. Please try again.';
                }
            }
        } else {
            $warning_msg[] = 'Please enter your old password.';
        }
    }
    ?>
    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - update Profile page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <!-- font awesome cdn link -->
    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
   

    <div class="main-container">
        <?php include '../components/admin_header.php'?>
         <section class="update-profile">
            <div class="heading">
                <h1>update profile details</h1>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="register">
                <div class="img-box">
                    <img src="../upload_file/<?= $fetch_profile['image'];?>">
                </div>
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>your name <span>*</span> </p>
                            <input type="text" name="name" placeholder="<?= $fetch_profile['name']?>" class="box">
                        </div>
                        <div class="input-field">
                            <p>your email <span>*</span> </p>
                            <input type="email" name="email" placeholder="<?= $fetch_profile['email']?>" class="box">
                        </div>
                        <div class="input-field">
                            <p>select picture <span>*</span> </p>
                            <input type="file" name="image" accept="image/*" class="box">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>old password <span>*</span> </p>
                            <input type="password" name="password" placeholder="Enter your old password" class="box">
                        </div>
                        <div class="input-field">
                            <p>new password <span>*</span> </p>
                            <input type="password" name="new_pass" placeholder="Enter your new password" class="box">
                        </div>
                        <div class="input-field">
                            <p>confirm password <span>*</span> </p>
                            <input type="password" name="cpass" placeholder="Confirm your password" class="box">
                        </div>
                    </div>
                </div>
                <div class="flex-btn">
                        <input type="submit" name="submit" value="update profile" class="btn" id="input">
                        <input type="reset" name="reset" id="input" value="Clear" class="btn" >
                    </div>
            </form>    
        </section> 
    </div>





<!-- sweetalert cdn link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<!-- custom js link -->
<script src="../js/admin_script.js"></script>
<?php include '../components/alert.php'?>
</body>
</html>