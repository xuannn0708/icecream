<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = 'location:login.php';  
    }
   
    include("../components/add_cart.php");

    if (isset($_POST[ 'delete_item'])) {
        $wishlist_id = $_POST[ 'wishlist_id'];
        

        $verify_delete = $conn->prepare( "SELECT * FROM wishlist WHERE id = ?");
        $verify_delete->execute([$wishlist_id]);
        if ($verify_delete->rowCount() > 0) {

        $delete_wishlist_id = $conn->prepare("DELETE FROM wishlist WHERE id = ?"); 
        $delete_wishlist_id->execute([$wishlist_id]);
        $success_msg[] = 'item removed from wishlist';
        }else{
        $warning_msg[] = 'item already removed';
    }
}
    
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
            <h1>my Wishlist</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Wishlist</span>
        </div>
    </div>
    <div class="products">
        <div class="heading">
            <h1>My wishlist</h1>
        </div>
        <div class="box-container">
        <?php
                $grand_total = 0;

                $select_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ?");
                $select_wishlist->execute([$user_id]);

                if ($select_wishlist->rowCount() > 0) {
                    while ($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)) {
                    
                    $select_product = $conn->prepare("SELECT * FROM product WHERE id = ?");
                    $select_product->execute([$fetch_wishlist['product_id']]);
                    
                    if ($select_product->rowCount() > 0) {
                        $fetch_product = $select_product->fetch(PDO::FETCH_ASSOC);

            ?>
            <form action="" method="post" class="box <?php if($fetch_product['stock']== 0){echo "disabled";}?>">
                <input type="hidden" name="wishlist_id" value="<?= $fetch_wishlist['id']; ?>">
                <img src="../upload_file/<?=$fetch_product['image'];?>" class= "image">
                
                <?php if($fetch_product['stock'] > 9){?>
                    <span class="stock" style="color:green;">In stock</span>
                
                <?php } elseif($fetch_product['stock']== 0){?>
                    <span class="stock" style="color:red;">Out of stock</span>

                <?php }else{?>
                    <span class="stock" style="color:red;">Hurry, left <?=$fetch_product['stock'];?>left</span>
                <?php }?>
                <div class="content">
                    
                    <div class="button">
                        <div><h3><?=$fetch_product['name'];?></h3></div>
                       
                        <div>
                            <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                           

                            <button type="submit" name="delete_item" onclick="return confirm('remove from wishlist');"> <i class="bx bx-x"></i>
                        </div>
                    </div>
                    <input type="hidden" name="product_id" value="<?=$fetch_product['id'];?>">
                    <p class="price">price RM<?=$fetch_product['price'];?></p>
                    <div class="flex">
                        <p class="price">price RM<?$fetch_product['price'];?>/-</p>
                    </div>
                    <div class="flex">
                        <input type="hidden" name ="qty" require min="1" value="1" max="99" maxlength="2" class="qty">
                        <a href="../home/checkout.php?get_id=<?=$fetch_product['id'];?>" class="btn">buy now</a>
                    </div>

                </div>
            </form>
            <?php
                    $grand_total += $fetch_wishlist['price'];
                    }  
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
