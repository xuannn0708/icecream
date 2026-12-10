<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';  
    }
    include("../components/add_wishlist.php");
    include("../components/add_cart.php");
    
?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Menu page</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <!-- font awesome cdn link -->
   
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
 
</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>Menu</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Menu</span>
        </div>
    </div>
    <div class="products">
        <div class="heading">
            <h1>our latest flavoure</h1>
        </div>
        <div class="box-container">
            <?php
                $select_product = $conn->prepare("SELECT * FROM product WHERE status = ?");
                $select_product->execute(['active']);

                if($select_product->rowCount() > 0){
                        while($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC)){
            ?>
            <form action="" method="post" class="box" <?php if($fetch_product['stock'] == 0){echo "disabled";} ?>">
                 <img src="../upload_file/<?= $fetch_product['image']; ?>" class="image">

                 <?php if($fetch_product['stock'] > 9){?>
                    <span class="stock" style="color:green;">In stock</span>
                <?php } elseif($fetch_product['stock']== 0){?>
                <span class="stock" style="color:red">Out of stock</span>
                <?php }else{?>
                    <span class="stock" style="color:red;">Hurry, left <?=$fetch_product['stock'];?></span>
                <?php }?>  
                <div class="content">
                   
                    <div class="button">
                        <div><h2 class="name"><?=$fetch_product['name'];?></h2></div>
                        <div>
                            <button type="submit" name="add_to_cart" ><i class="bx bx-cart"></i></button>
                            <button type="submit" name="add_to_wishlist"><i class="bx bx-heart"></i></button>                           
                        </div>
                    </div>
                    <p class="price">price RM<?= $fetch_product['price'];?></p>
                    <input type="hidden" name="product_id" value="<?=$fetch_product['id'];?>">
                    <div class="flex-btn">
                        <a href="../home/checkout.php?get_id=<?=$fetch_product["id"]?>" class="btn">buy now</a>
                        <input type="number" name="qty" require min="1"value="1" max="99" maxlength="2" class="qty box">
                    </div>
                </div>      
            </form>
            <?php
                        }
                    }else{
                        echo '
                            <div class="empty">
                                <p>no product found</p>
                            </div>';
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
