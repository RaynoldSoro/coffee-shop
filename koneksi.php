<?php
// ... Kode debugging
$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db = "db_coffeeshop"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()){
    echo "Koneksi database GAGAL! Kesalahan: " . mysqli_connect_error();
    exit(); 
}
?>