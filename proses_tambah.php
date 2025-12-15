<?php
session_start();
include "koneksi.php";

// pastiin user udah login
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

$title = $_POST['title'];
$description = $_POST['description'];
$id_category = $_POST['id_category'];
$id_user = $_SESSION['id_user']; // ambil dari session

$sql = "INSERT INTO todo (title, description, created_at, updated_at, status, id_user, id_category)
        VALUES ('$title', '$description', NOW(), NOW(), 'pending', '$id_user', '$id_category')";

$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?tambah=berhasil");
} else {
    header("location:index.php?tambah=gagal");   
}
?>