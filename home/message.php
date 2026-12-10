<?php
include("../components/connect.php");

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
    header('location:login.php');
}

// Deleting a message
if (isset($_POST['delete_message'])) {
    $message_id = $_POST['message_id'];
    $delete_message = $conn->prepare("DELETE FROM `message` WHERE id = ?");
    $delete_message->execute([$message_id]);
    $success_msg[] = 'Message deleted successfully';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Ice-Cream - User Messages</title>
    <link rel="stylesheet" type="text/css" href="../css/user_style.css?v=2">
    <!-- Font Awesome CDN -->
    <link rel="shortcut icon" href="../image/logo.jpg" type="C:\xampp\htdocs\tasty_icecream_shop\image">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.css">
</head>
<body>
    <?php include '../components/user_header.php'; ?>
    <div class="banner">
        <div class="detail">
            <h1>My Messages</h1>
            <p>Here you can view or delete messages you've sent to us.</p>
            <span><a href="home.php">home</a><i class="bx bx-right-arrow-alt"></i>Messages</span>
        </div>
    </div>

    <section class="messages">
        <div class="heading">
            <h1>Your Messages</h1>
        </div>

        <div class="box-container">
            <?php
            $select_messages = $conn->prepare("SELECT * FROM `message` WHERE user_id = ?");
            $select_messages->execute([$user_id]);

            if ($select_messages->rowCount() > 0) {
                while ($fetch_message = $select_messages->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="box">
                <h3>Subject: <?= htmlspecialchars($fetch_message['subject']); ?></h3>
                <p><strong>Name:</strong> <?= htmlspecialchars($fetch_message['name']); ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($fetch_message['email']); ?></p>
                <p><strong>Message:</strong> <?= nl2br(htmlspecialchars($fetch_message['message'])); ?></p>
                <form action="" method="post" class="flex-btn">
                    <input type="hidden" name="message_id" value="<?= $fetch_message['id']; ?>">
                    <button type="submit" name="delete_message" class="btn" onclick="return confirm('Are you sure you want to delete this message?');">Delete</button>
                </form>
            </div>
            <?php
                }
            } else {
                echo '<p class="empty">You have no messages yet.</p>';
            }
            ?>
        </div>
    </section>

    <?php include '../components/footer.php'; ?>
    <!-- SweetAlert CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Custom JS -->
    <script src="../js/user_script.js"></script>
    <?php include '../components/alert.php'; ?>
</body>
</html>
