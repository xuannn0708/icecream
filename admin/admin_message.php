<?php

    include("../components/connect.php");
    if(isset($_COOKIE['seller_id'])){
        $seller_id = $_COOKIE['seller_id'];
    }else{
        $seller_id = '';
        header('location:login.php');
    }

    //delete message from database
    if(isset($_POST['delete'])){
        $delete_id = $_POST['delete_id'];
        $verify_delete = $conn->prepare("DELETE FROM message where id = ?");
        $verify_delete->execute([$delete_id]);
        $success_msg[] = 'message deleted successfully';

        // if($verify_delete->rowCount() > 0){
            
        //     $delete_msg = $conn->prepare("DELETE FROM message where id = ?");
        //     $delete_msg->execute([$delete_id]);

        //     $success_msg[] = 'message deleted successfully';
        // }else{
        //     $warning_msg[] = 'message already deleted';
        // }
    }

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - Seller message page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <!-- font awesome cdn link -->
    
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
   

    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
         <section class="message-container">
            <div class="heading">
                <h1>Unread message</h1> 
            </div>
            <div class="box-container">
                <?php
                    $select_message = $conn->prepare("SELECT * FROM message");
                    $select_message->execute();
                    if($select_message->rowCount() > 0){
                    while($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)){
                ?>
                <div class='box'>
                        <h3 class='name'><?= $fetch_message['name']; ?></h3>
                        <h4><?= $fetch_message['subject']; ?></h4>
                        <p><?= $fetch_message['message']; ?></p>
                        <form action="" method="post">
                        <input type="hidden" name="delete_id" value="<?= $fetch_message['id']; ?>" class="btn">
                        <input type="submit" name="delete" value="delete message" class="btn">
                            
                        </form>
                </div>
                <?php
                    }  
                }else{
                    echo '<div class="empty">
                    <p>no unread message yet!</p>       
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