<?php
   $host = 'db.fr-roub1.bengt.wasmernet.com';
   $db_name = 'db_c51ef939';
   $user_name = 'user_b108b3f1';
   $user_password = 'pw_8pyAmSdJRSzGwx192BZdY1tAhNa5CgEX';
   
   try {
    $conn = new PDO(
        "mysql:host=$host;port=20184;dbname=$db_name;charset=utf8mb4",
        $user_name,
        $user_password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    } catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please try again later.');
    }

    function unique_id(){
        $chars = "0123456789";
        $charLength = strlen($chars);
        $randomString = '';
        for($i=0; $i < 2; $i++){
            $randomString.=$chars[mt_rand(0, $charLength - 1)];
        }
        return $randomString;
    }
?>
