<?php
session_start();
include "koneksi.php";

// Cek login
if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// Ambil id dari URL
$id_todo = $_GET['id_todo'];
$id_user = $_SESSION['id_user'];

// Ambil data todo
$sql = "SELECT * FROM todo WHERE id_todo = $id_todo AND id_user = $id_user";
$query = mysqli_query($koneksi, $sql);
$todo = mysqli_fetch_assoc($query);

// Jika data tidak ada, kembali ke index
if(!$todo) {
    header("Location: index.php");
    exit;
}

// Ambil kategori
$kategori_query = mysqli_query($koneksi, "SELECT * FROM category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tambah-edit.css">
    <title>Edit</title>
</head>
<body>
    <nav class="navbar">
        <h2 class="logo">TodoSsaa</h2>
        <ul class="nav-todo">
            <li><a href="index.php">Home</a></li>
            <li><a href="">Pending</a></li>
            <li><a href="">Finish</a></li>
            <li><a href="">Favorite</a></li>
        </ul>
        <div class="profile-logout">
            <div>
                <button class="btn-logout"><a href="logout.php">logout</a></button>
            </div>
            <div class="profile">
                <img src="asset\profile 1.jpg" alt="" class="profile-pict" height="60px" width="60px">
            </div>
        </div>
    </nav>
    <div class="container">
        <form action="proses_edit.php" method="post">
            <h2 class="title-form">FORM EDIT</h2>
            <input type="hidden" name="id_todo" value="<?= $todo['id_todo'] ?>">

            <label for="title">Judul: </label><br>
            <input type="text" name="title" value="<?= $todo['title'] ?>" required><br><br>

            <label for="description">Deskripsi: </label><br>
            <textarea name="description" cols="30" rows="10" required><?= $todo['description'] ?></textarea><br><br>

            <label for="id_category">Kategori: </label><br>
            <select name="id_category" required>
                <option value="">--Pilih Kategori--</option>
                <?php while($kategori = mysqli_fetch_assoc($kategori_query)): ?>
                    <option value="<?= $kategori['id_category'] ?>" 
                        <?= ($kategori['id_category'] == $todo['id_category']) ? 'selected' : '' ?>>
                        <?= $kategori['category'] ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <button type="submit" class="sub-btn">Simpan</button>
            <button type="button" class="batal-btn">
                <a href="index.php">Batal</a>
            </button>
        </form>
    </div>
</body>
</html>