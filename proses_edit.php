<?php
session_start();
include "koneksi.php";

// Cek login
if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari form
$id_todo = $_POST['id_todo'];
$title = $_POST['title'];
$description = $_POST['description'];
$id_category = $_POST['id_category'];
$id_user = $_SESSION['id_user'];

// Update data
$sql = "UPDATE todo SET 
        title = '$title', 
        description = '$description', 
        id_category = '$id_category', 
        updated_at = NOW() 
        WHERE id_todo = $id_todo AND id_user = $id_user";

$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:index.php?edit=berhasil");
} else {
    header("location:index.php?edit=gagal");   
}
?>