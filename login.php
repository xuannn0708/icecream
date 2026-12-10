<?php
     include __DIR__ . '/connect.php';
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
        
       
    }
 
    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        try {
            $select_user = $conn->prepare('SELECT * FROM users WHERE email = ? AND password = ?');
            $select_user->execute([$email, $password]);
            $user = $select_user->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                setcookie('user_id', $user['user_id'], time() + 60 * 60 * 24 * 30, '/');
                header('Location: home.php');
                exit;
            }

            $select_seller = $conn->prepare('SELECT * FROM sellers WHERE email = ? AND password = ?');
            $select_seller->execute([$email, $password]);
            $seller = $select_seller->fetch(PDO::FETCH_ASSOC);

            if ($seller) {
                setcookie('seller_id', $seller['id'], time() + 60 * 60 * 24 * 30, '/');
                header('Location: dashboard.php');
                exit;
            }

            $warning_msg[] = 'Incorrect email or password.';
        } catch (PDOException $e) {
            error_log('Login failed: ' . $e->getMessage());
            $warning_msg[] = 'Login is unavailable. Check the database setup.';
        }
    }
?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Login page</title>
    <link rel="stylesheet" type="text/css" href="user_style.css?v=2">
    <!-- font awesome cdn link -->
   
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
 
</head>
<body>
    <?php include __DIR__ . '/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>Login</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Login</span>
        </div>
    </div>
    <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="login">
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
                <p class="link">Do not have an account?<a href="register.php">Register Now</a> </p>
                <div class="btn-between">
                    <input type="submit" name="submit" id="input" value="Login" class="btn">
                    <input type="reset" name="reset" id="input" value="Clear" class="btn">
                </div>
            </form>
        </div>
 
   
 
 
 
<!-- sweetalert cdn link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
 
<!-- custom js link -->
<?php include __DIR__ . '/footer.php';?>
<script src="user_script.js"></script>
<?php include __DIR__ . '/alert.php';?>
 
</body>
</html>
