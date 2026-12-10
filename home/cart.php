<?php
     include("../components/connect.php");
     if(isset($_COOKIE['user_id'])){
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = 'location:login.php';       
    }

    if (isset($_POST['update_cart'])) {
        $cart_id = $_POST['cart_id'];
        $cart_id = filter_var($cart_id);

        $qty = $_POST['qty'];
        $qty = filter_var($qty);
        $update_qty = $conn->prepare("UPDATE cart SET qty = ? WHERE id = ?");
        $update_qty->execute([$qty, $cart_id]);
        $success_msg[] = 'cart quantity updated successfully';
    }

    if (isset($_POST['delete'])) {
        $cart_id = $_POST['cart_id'];
        $cart_id = filter_var($cart_id);
        $verify_delete_item = $conn->prepare("SELECT * FROM cart WHERE id = ?"); 
        $verify_delete_item->execute([$cart_id]);

        if ($verify_delete_item->rowCount() > 0) {
        $delete_cart_id = $conn->prepare("DELETE FROM cart WHERE id = ?");
        $delete_cart_id->execute([$cart_id]);

        $success_msg[] = 'cart item delete successfully';
    }else{
        $warning_msg[] = 'cart item already deleted';
    }
}

    if (isset($_POST['empty_cart'])) {
        $verify_empty_item = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
        $verify_empty_item->execute([$user_id]);
        if ($verify_empty_item->rowCount() > 0) {
        $delete_cart_id = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $delete_cart_id->execute([$user_id]);
        $success_msg[] = 'empty cart successfully';
        }else{
        $warning_msg[] = 'your cart is already empty';
    }
        }
?>
 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - User cart page</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <!-- font awesome cdn link -->
   
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
 
</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>Cart</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod<br>
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, </p>
            <span> <a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Cart</span>
        </div>
    </div>
    <div class="products">
        <div class="heading">
            <h1>my cart</h1>
        </div>
        <div class="box-container">
            <?php
                $grand_total = 0;
                $select_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
                $select_cart->execute([$user_id]);

                if ($select_cart->rowCount() > 0) {
                    while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                        $select_product = $conn->prepare("SELECT * FROM product WHERE id = ?");
                        $select_product->execute([$fetch_cart['product_id']]);
                        
                        if ($select_product->rowCount() > 0) {
                            $fetch_product = $select_product->fetch(PDO::FETCH_ASSOC);
            ?>
            <form action="" method="post" class="box <?php if($fetch_product['stock']== 0){echo 'disabled';};?>">
        
            <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
            <img src="../upload_file/<?= $fetch_product['image']; ?>" class="image">
            <?php if($fetch_product['stock'] > 9){?>
                <span class="stock" style="color:green;">In stock</span>

            <?php } elseif($fetch_product['stock']== 0){?>
                <span class="stock" style="color:red;">Out of stock</span>

            <?php }else{?>
                <span class="stock" style="color:red">Hurry left <?= $fetch_product['stock'];?>left</span>
            <?php } ?>
            <div class="content">
                <img src="image/shape-19" class="shap">
                <h3 class="name"><?=$fetch_product['name'];?></h3>
                <div class="flex-btn">
                    <p class="price">price RM<?= $fetch_product['price'];?></p>

                    <input type="number" name="qty" require min="1" value="<?=$fetch_cart['qty']?>" max="99" maxlength="2" class="box qty">
                    <button type="submit" name="update_cart" class="bx bxs-edit fa-edit box"></button>
                </div>
                <div class="flex-btn">
                    <p class="sub-total">sub total: <span>RM<?= $sub_total = (intval($fetch_cart['qty']) * floatval($fetch_cart['price']));?></span></p>

                    <button type="submit" name="delete" class="btn" onclick="return confirm('remove from cart');">delete</button>
                </div>
            </div>
            </form>
            <?php
                    $grand_total += $sub_total;
                    }else{
                        echo '
                        <div class="empty">
                            <p>no product was found!</p>
                        </div>';
                    }
                    }
                }else{
                    echo '
                <div class="empty">
                    <p>no product added yet!</p>
                </div>';
            }
            
            ?>
        </div>
        <?php if($grand_total != 0){ ?>
            <div class="cart-total">
                <p>total amount payble:<span>RM<?=$grand_total;?></span></p>
                <div class="button">
                    <form action="" method="post">
                        <button type="submit" name="empty_cart" class="btn" onclick="return confirm('are you sure to empty your cart');">empty cart</button>
                    </form>
                    <a href="../home/checkout.php" class="btn">proceed to checkout</a>
                </div>
            </div>
        
        <?php }?>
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
