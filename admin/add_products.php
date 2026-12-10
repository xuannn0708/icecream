<?php

    include("../components/connect.php");
    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }

    //add product in database
    if(isset($_POST['publish'])){
        $id = unique_id();

        $name = $_POST['name'];

        $price = $_POST['price'];

        $description = $_POST['description'];

        $stock = $_POST['stock'];

        $status= 'active';

        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['name'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_floder = '../upload_file/'.$image;

        $select_image = $conn->prepare("SELECT * FROM product where image = ? AND seller_id = ?");
        $select_image->execute([$image,$seller_id]);
        move_uploaded_file($image_tmp_name, $image_floder);



        if(isset($image)){
            if($select_image->rowcount() > 0){
                $warning_msg[] = 'This image is already exist!';
            }else{
                $insert_product = $conn->prepare("INSERT INTO product (id, seller_id, name, price, image, stock, description, status) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
                $insert_product->execute([$id,$seller_id,$name,$price,$image,$stock,$description,$status]);
                move_uploaded_file($image_tmp_name, $image_floder);
                $success_msg[] = 'Successful!';
            }
        }else{

        }
        
    }      
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Add product page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <!-- font awesome cdn link -->
    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
   

    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        <section class="post-editor">
            <div class="heading">
                <h1>Add Products</h1> 
            </div>
            <div class="form-container">
                <form action="" method="post" enctype="multipart/form-data" class="register">
                    <div class="input-field">
                        <p>Product Name <span>*</span></p>
                        <input type="text" name="name" maxlength="100" placeholder="Enter product name" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Product Price <span>*</span></p>
                        <input type="number" name="price" maxlength="100" placeholder="Enter product price" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Product Introduce <span>*</span></p>
                        <textarea name="description" required maxlength="1000" placeholder="Enter product description" class="box"></textarea>
                    </div>
                    <div class="input-field">
                        <p>Product Stock<span>*</span></p>
                        <input type="number" name="stock" maxlength="10" min="0" max="999999" placeholder="Enter product stock" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Product Image<span>*</span></p>
                        <input type="file" name="image" accept="image/*" required class="box">
                    </div>
                    <div class="flex-btn">
                        <input type="submit" name="publish" value="Post" class="btn" id="input">
                        <input type="reset" name="reset" id="input" value="Clear" class="btn">
                    </div>
                </form>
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