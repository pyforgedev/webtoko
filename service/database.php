<?php

$hostname = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";
$database_name = getenv('DB_NAME') ?: "toko_kesehatan";

$db = mysqli_connect($hostname, $username,$password,$database_name);

if($db->connect_error){
    echo "koneksi error";
    die("error");
}


?>