<?php
session_start();
include "koneksi.php";

// Pastikan user sudah login
if(!isset($_SESSION['id_user'])) {
    die("Not logged in");
}

// Ambil data dari POST
$id_todo = $_POST['id_todo'];
$status = $_POST['status'];
$id_user = $_SESSION['id_user'];

// Update status
$sql = "UPDATE todo SET status = '$status', updated_at = NOW() 
        WHERE id_todo = $id_todo AND id_user = $id_user";
$query = mysqli_query($koneksi, $sql);

if($query){
    echo "success";
} else {
    echo "error: " . mysqli_error($koneksi);
}
?>