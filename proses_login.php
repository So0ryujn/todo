<?php
session_start();
include "koneksi.php";

$email = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

if($user && $password == $user['password']){
    // SIMPAN ID_USER, bukan email saja
    $_SESSION['id_user'] = $user['id_user'];  
    $_SESSION['user'] = $user['email'];
    $_SESSION['nama'] = $user['nama']; // optional
    
    header("Location: index.php?login=sukses");
    exit;
} else {
    header("Location: login.php?login=gagal");
    exit;
}
?>