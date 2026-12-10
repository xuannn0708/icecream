<?php

   // Wasmer provides these connection values as application environment variables.
   $host = getenv('DB_HOST') ?: 'db.fr-roub1.bengt.wasmernet.com';
   $port = getenv('DB_PORT') ?: '20184';
   $db_name = getenv('DB_NAME') ?: 'db_c51ef939';
   $user_name = getenv('DB_USERNAME') ?: 'user_b108b3f1';
   $user_password = getenv('DB_PASSWORD') ?: 'pw_8pyAmSdJRSzGwx192BZdY1tAhNa5CgEX';
   
   try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4", $user_name, $user_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
    }

    if(!$conn){
        echo "connected";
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