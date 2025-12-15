<?php
session_start();
include "koneksi.php";

// Cek session dulu
if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil parameter filter
$search_category = isset($_GET['search_category']) ? $_GET['search_category'] : '';
$filter_category = isset($_GET['filter_category']) ? $_GET['filter_category'] : '';

// Query ambil data dengan filter
$sql = "SELECT todo.id_todo, todo.title, todo.description, todo.created_at, todo.updated_at, todo.status, category.category 
        FROM todo 
        JOIN category ON todo.id_category = category.id_category 
        WHERE todo.id_user = $id_user";

// Tambahkan filter jika ada
if(!empty($search_category)) {
    $sql .= " AND category.category LIKE '%$search_category%'";
}

if(!empty($filter_category)) {
    $sql .= " AND category.id_category = '$filter_category'";
}

$query = mysqli_query($koneksi, $sql);

// Ambil data kategori untuk dropdown
$kategori_query = mysqli_query($koneksi, "SELECT * FROM category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Home</title>
    <style>
        .status-pending {
            background-color: #0062ffff;
            color: white;
        }
        .status-finish {
            background-color: #28a745;
            color: white;
        }
        .filter-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .filter-form select, .filter-form input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .filter-form button {
            padding: 8px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .filter-form button:hover {
            background-color: #0056b3;
        }
        .reset-btn {
            background-color: #6c757d !important;
        }
        .reset-btn:hover {
            background-color: #545b62 !important;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h2 class="logo">TodoSsaa</h2>
        <ul class="nav-todo">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php?status=pending">Pending</a></li>
            <li><a href="index.php?status=finish">Finish</a></li>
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
        <div class="tambah-filter">
            <div class="filter">
                <form method="GET" action="index.php" class="filter-form">
                    <select name="filter_category" id="filter_category">
                        <option value="">--Semua Kategori--</option>
                        <?php 
                        // Reset pointer
                        mysqli_data_seek($kategori_query, 0);
                        while($kategori = mysqli_fetch_assoc($kategori_query)): 
                        ?>
                            <option value="<?= $kategori['id_category'] ?>" 
                                <?= ($filter_category == $kategori['id_category']) ? 'selected' : '' ?>>
                                <?= $kategori['category'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    
                    <input type="text" name="search_category" placeholder="Cari kategori..." 
                           value="<?= htmlspecialchars($search_category) ?>">
                    
                    <button type="submit">Filter</button>
                    <button type="button" class="reset-btn" onclick="window.location.href='index.php'">
                        Reset
                    </button>
                </form>
            </div><br>
        </div>
        <div class="tambah">
            <button class="btn-tambah"><a href="tambah.php">Tambah</a></button>
        </div>
        
        <div class="card">
            <?php 
            if(mysqli_num_rows($query) > 0) {
                while ($todo = mysqli_fetch_assoc($query)) { 
                    $isFinish = $todo['status'] == 'finish';
            ?>
            <div class="todo-card1">
                <p class="category"><?= $todo['category']?></p>
                <span>❤️</span>
                <hr>
                <div class="card-info2">
                    <p><?= $todo['title']?></p>
                    <div class="info">
                        <p class="desc"><?= $todo['description']?></p>
                        <p>Dibuat: <?= $todo['created_at']?></p>
                        <p>Diupdate: <?= $todo['updated_at']?></p>
                    </div>
                    <div class="btn-card">
                        <button class="btn-status <?= $isFinish ? 'status-finish' : 'status-pending' ?>" 
                                onclick="toggleStatus(<?= $todo['id_todo'] ?>, this)">
                            <?= $isFinish ? 'Finish' : 'Pending' ?>
                        </button>
                        <button class="btn-card edit">
                            <a href="edit.php?id_todo=<?= $todo['id_todo'] ?>">Edit</a>
                        </button>
                        <button class="btn-card delete">
                            <a href="hapus.php?id_todo=<?= $todo['id_todo'] ?>" 
                               onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </button>
                    </div>
                </div>
            </div>
            <?php 
                }
            } else {
                echo "<p style='text-align: center; color: #666;'>Tidak ada todo ditemukan</p>";
            }
            ?>
        </div>
    </div>

    <script>
        function toggleStatus(id_todo, button) {
            // Toggle teks dan kelas
            if (button.textContent === 'Pending') {
                button.textContent = 'Finish';
                button.classList.remove('status-pending');
                button.classList.add('status-finish');
                updateStatus(id_todo, 'finish');
            } else {
                button.textContent = 'Pending';
                button.classList.remove('status-finish');
                button.classList.add('status-pending');
                updateStatus(id_todo, 'pending');
            }
        }

        function updateStatus(id_todo, status) {
            // Kirim request ke server untuk update status
            fetch('update_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id_todo=' + id_todo + '&status=' + status
            })
            .then(response => response.text())
            .then(data => {
                console.log('Status updated:', data);
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>