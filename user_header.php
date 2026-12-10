<header class="header">
    <section class="flex">
        <a href="../home/home.php" class="logo"> <img src="../image/logo.jpg" width="130px"></a>
        <nav class="navbar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="order.php">Order</a></li>
                <li><a href="contact.php">Contact Us</a></li>               
            </ul>
        </nav>
         <form action="" method="post" class="search-form">
            <input type="text" name="search_product" placeholder="search product..." required maxlength="100">
            <button type="submit" class="fa-solid fa-magnifying-glass" id="search_product_btn"></button>
         </form>
         <div class="icons">
            <div class="fa-solid fa-list" id="menu-btn"></div>
            <div class="fa-solid fa-magnifying-glass" id="search-btn"></div>

            <?php
            $total_wishlist_items = 0;
            try {
                $count_wishlist_item = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ?");
                $count_wishlist_item->execute([$user_id]);
                $total_wishlist_items = $count_wishlist_item->rowCount();
            } catch (PDOException $e) {
                error_log('Wishlist count unavailable: ' . $e->getMessage());
            }
            ?>
            <a href="wishlist.php"><i class="bx bx-heart"></i><sup><?=$total_wishlist_items;?></sup></a>
        <?php
            $total_cart_items = 0;
            try {
                $count_cart_item = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
                $count_cart_item->execute([$user_id]);
                $total_cart_items = $count_cart_item->rowCount();
            } catch (PDOException $e) {
                error_log('Cart count unavailable: ' . $e->getMessage());
            }
        ?>
            <a href="cart.php"><i class="bx bx-cart"></i><sup><?= $total_cart_items; ?></sup></a>
            <div class="fa-solid fa-user" id="user-btn"></div>
         </div>
    </section>
        <div class="profile-detail">
            <?php
                $fetch_profile = null;
                try {
                    $select_profile = $conn->prepare("SELECT username AS name, profile_picture AS image FROM `users` WHERE user_id = ?");
                    $select_profile->execute([$user_id]);
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    error_log('Profile lookup unavailable: ' . $e->getMessage());
                }
                if ($fetch_profile) {
            ?>
            
            <img src="../upload_file/<?= $fetch_profile['image']; ?>"class="logo-img" width="120" height="120">
            <h3 style="margin-bottom: 1rem;"><?= $fetch_profile['name']; ?></h3>
            <div class="flex-btn">
                <a href="../home/userprofile.php" class="btn">View profile</a>
                <a href="../components/user_logout.php" onclick="return confirm('logout from this website');" class="btn">logout</a>
            </div>  
            <?php }else{ ?>
                
                <h3 style="margin-bottom: 1rem;">please login or register</h3>
                <div class="flex-btn">
                    <a href="login.php" class="btn">login</a>
                    <a href="register.php" class="btn">register</a>
                </div>
            <?php }?>
        </div>
    
</header>
