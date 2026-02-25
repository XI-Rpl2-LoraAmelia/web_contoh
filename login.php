<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);


        if($cek > 0){
            echo "<h3 class='success'>Login Berhasil!</h3>";
            echo "<p>Selamat datang, <b>$username</b>.</p>";
        } else {
            echo "<h3 class='fail'>Login Gagal!</h3>";
            echo "<p>Username atau password salah.</p>";
            echo "<a href='index.php'>Kembali ke Login</a>";
        }
?>


