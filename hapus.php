<?php
session_start();
include "koneksi.php";

// Pastikan user sudah login
if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// Ambil id_todo dari URL
$id_todo = $_GET['id_todo'];
$id_user = $_SESSION['id_user'];

// Hapus data yang sesuai dengan id_todo DAN id_user
$sql = "DELETE FROM todo WHERE id_todo = $id_todo AND id_user = $id_user";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?hapus=berhasil");
} else {
    header("location:index.php?hapus=gagal");   
}
?>