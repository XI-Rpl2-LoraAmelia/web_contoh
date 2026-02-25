<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Login | Belajar dengan Bu Lora Amelia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .result-box {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            width: 350px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h3 {
            color: #333;
            margin-bottom: 10px;
        }

        p {
            color: #555;
            font-size: 15px;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            background-color: #4CAF50;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
        }

        a:hover {
            background-color: #45a049;
        }

        .fail {
            color: red;
        }

        .success {
            color: green;
        }
    </style>
</head>
<body>
    <div class="result-box">
        <?php
        if($cek > 0){
            echo "<h3 class='success'>Login Berhasil!</h3>";
            echo "<p>Selamat datang, <b>$username</b>.</p>";
        } else {
            echo "<h3 class='fail'>Login Gagal!</h3>";
            echo "<p>Username atau password salah.</p>";
            echo "<a href='index.php'>Kembali ke Login</a>";
        }
        ?>
    </div>
</body>
</html>
