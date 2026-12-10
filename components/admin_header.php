

<header>
    <div class="header-contain">
        <div class="logo">
            <a href="../home/home.php"><img src="../image/logo.jpg" width="130px"></a>
        </div>
        <h2>Tasty Ice-Cream</h2>
        <div class="right">
            <div class="fa-solid fa-user" id="user-btn"></div>
            <div class="toggle-btn"><i class="fa-solid fa-bars"></i></div>
        </div>
    </div>   
        <div class="profile-detail">
            <?php
             $select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
             $select_profile->execute([$seller_id]);

                if ($select_profile->rowCount() > 0) {
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
    
            ?>
            <div class="profile">
                <img src="../upload_file/<?= $fetch_profile['image']; ?>" class="logo-img" width="120" height="120">
                <p><?= $fetch_profile['name']; ?></p>
                <div class="flex-btn">
                    <a href="profile.php" class="btn">profile</a>
                    <a href="../components/admin_logout.php" onclick="return confirm('Logout from this website?');" class="btn">Logout</a>
                </div>
            </div>
            <?php }?>
        </div>
</header>

<div class="sidebar-container">
    <div class="sidebar">
        <?php

            $select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE id = ?");
            $select_profile->execute([$seller_id]);

            if ($select_profile->rowCount() > 0) {
                $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
    
            }
        ?>       
        <div class="profile">      
            <img src="../upload_file/<?= $fetch_profile['image']; ?>" class="logo-img" width="140" height="140">
            <p><?= $fetch_profile['name']; ?></p>     
        </div>
        <hr>
        <h5>menu</h5>
        <div class="navbar">
            <ul>
                <li><a href="dashboard.php"><i class="fa-solid fa-house"></i>Dashboard</a></li>
                <li><a href="add_products.php"><i class="fa-solid fa-shop"></i>Add Product</a></li>
                <li><a href="view_product.php"><i class="fa-solid fa-square-caret-down"></i>View Product</a></li>
                <li><a href="company.php"><i class="fa-solid fa-building"></i>Company</a></li>
                <li><a href="../components/admin_logout.php" onclick="return confirm('Logout from this website?');"><i class="fa-solid fa-right-from-bracket"></i>Logout</a></li>
            </ul>
        </div>
        <hr>
        <h5>Find Us</h5>

        
        <div class="social-links">
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-linkedin"></i>
            <i class="fa-brands fa-twitter"></i>
            <i class="fa-brands fa-threads"></i>
        </div>
    </div>
</div>