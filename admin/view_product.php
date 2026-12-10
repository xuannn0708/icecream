<?php

    include("../components/connect.php");
    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }

    //delete product
    if(isset($_POST['delete'])){
        $p_id = $_POST['product_id'];
        $delete_product = $conn->prepare("DELETE From product where id = ?");
        $delete_product->execute([$p_id]);
        $success_msg[] = 'product deleted successfully';
    }

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Show product page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <!-- font awesome cdn link -->
    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
   

    <div class="main-container">
        <?php include '../components/admin_header.php'?>
         <section class="show-product">
            <div class="heading">
                <h1>View Product</h1> 
            </div>
            <div class="box-container">
                <?php
                    $select_product = $conn->prepare("SELECT * FROM product where seller_id =?");
                    $select_product->execute([$seller_id]);

                    if($select_product->rowCount() > 0){
                        while($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC)){
                ?>
                <form action="" method="post" class="box">
                    <input type="hidden" name="product_id" value="<?= $fetch_product['id']; ?>">
                    <?php if($fetch_product['image'] != ''){?>
                        <img src="../upload_file/<?=$fetch_product['image']; ?>" class="image">
                    <?php } ?>
                        <div class="status" style="color: <?php if($fetch_product['status'] == 'active'){
                            echo "green";
                            }else{
                                echo "red";
                            } ?>">
                            <?= $fetch_product['status']; ?>
                        </div>
                        <div class="price">RM<?= $fetch_product['price']; ?></div>
                        <div class="content">
                            <div class="title"><?= $fetch_product['name']?></div>
                            <div class="flex-btn">
                                <button type="submit" name="delete" class="btn" onclick="return confirm('delete this product');">delete product</button>
                                <a href="read_product.php?post_id=<?= $fetch_product['id']; ?>" class="btn">read product</a>
                            </div>
                        </div>
                </form>
                <?php }
                    }else{
                        echo '<div class="empty">
                                <p>no product added yet! <br><br> <a href="add_products.php" class="btn">add products</a> </p>       
                                </div>';
                }
                ?> 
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