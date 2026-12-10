<?php

   $host = 'localhost';
   $db_name = 'icecream';
   $user_name = 'root';
   $user_password = '';
   
   try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $user_name, $user_password);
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