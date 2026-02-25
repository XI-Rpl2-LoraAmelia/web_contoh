<?php

$server   = "localhost";   
$username = "root";        
$password = "";            
$database = "belajarlora";  

$koneksi = mysqli_connect($server, $username, $password, $database);

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}else{
    echo "Koneksi ke database berhasil!";
}
?>
