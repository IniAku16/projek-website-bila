<?php
include 'koneksi.php'; // koneksi ke database

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h3>Berita tidak ditemukan.</h3>";
    exit;
}

$id = (int)$_GET['id'];
$query = mysqli_query($kon, "SELECT * FROM berita WHERE id = $id");

if (!$query || mysqli_num_rows($query) === 0) {
    echo "<h3>Berita tidak ditemukan.</h3>";
    exit;
}

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['judul']) ?> - SMKN 64 Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, #1e1e2f, #2c2c3f);
            color: #f8f9fa;
        }
        .hero {
            padding: 60px 20px;
            background: linear-gradient(to right, #4e54c8, #8f94fb);
            color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.4);
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }
        .content {
            max-width: 800px;
            margin: -40px auto 40px;
            background-color: #212529;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .content img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .btn-back {
            background-color: #8f94fb;
            color: white;
            border: none;
        }
        .btn-back:hover {
            background-color: #4e54c8;
        }
        footer {
            padding: 20px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- Hero Section -->
<div class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold"><?= htmlspecialchars($data['judul']) ?></h1>
    </div>
</div>

<!-- Main Content -->
<div class="content container text-white">
    <img src="Assets/<?= htmlspecialchars($data['gambar']) ?>" alt="<?= htmlspecialchars($data['judul']) ?>">
    <p style="white-space: pre-wrap;"><?= nl2br(htmlspecialchars($data['isi'])) ?></p>
    <a href="berita.php" class="btn btn-back mt-4">← Kembali ke Berita</a>
</div>

<!-- Footer -->
<footer class="text-center text-white bg-transparent">
    <div class="container">
        <p>© 2024 SMK Negeri 64 Jakarta. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>