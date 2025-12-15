<?php
session_start();
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM category");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tambah-edit.css">
    <title>Tambah</title>
</head>
<body>
    <nav class="navbar">
        <h2 class="logo">TodoSsaa</h2>
        <ul class="nav-todo">
            <li><a href="index.php">Home</a></li>
            <li><a href="">Pending</a></li>
            <li><a href="">Finish</a></li>
            <li><a href="">Favorite</a></li>
            <!-- <li><select name="" id="">
                <option value="">--Pilih Kategori--</option>
                <option value="">1</option>
                <option value="">2</option>
            </select></li>
            <li>
                <input type="search" name="" id="" placeholder=" Search" >
            </li> -->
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
        <form action="proses_tambah.php" method="post">
            <h2 class="title-form">FORM TAMBAH</h2>
            <label for="">Judul: </label><br>
            <input type="text" name="title" id="" class="inp judul"><br><br>

            <label for="" >Dekskripsi: </label><br>
            <textarea name="description" id="" cols="30" rows="10"></textarea><br><br>

            <label for="" class="inp kategori">Kategori: </label><br>
            <select name="id_category" id="">
                <option value="">--Pilih Kategori--</option>

                <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <option value="<?= $row['id_category']; ?>">
                        <?= $row['category']; ?>
                    </option>
                <?php endwhile; ?>

            </select>

            <br>


            <button type="submit" class="sub-btn">Tambah</button>
            <button class="batal-btn"><a href="index.php" >Batal</a></button>

        </form>
    </div>
</body>
</html>