<?php
include 'koneksi.php'; // Pastikan koneksi database sudah benar
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK NEGERI 64 JAKARTA</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Topbar -->
    <div id="topbar" class="text-white py-2 small">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- Contact Info -->
            <div class="contact-info">
                <ul class="list-inline mb-0">
                <li class="list-inline-item me-4">
                <a href="https://wa.me/6289788891895" target="_blank"><i class="bi bi-telephone-fill"></i> 08978891895 (Hilal)</a></li>
                <li class="list-inline-item me-4">
            <a href="https://wa.me/6281212001521" target="_blank"><i class="bi bi-telephone-fill"></i> 081212001521 (Agus)</a></li>
            <li class="list-inline-item">
                <i class="bi bi-envelope-fill"></i> info.smkn64jkt@gmail.com
            </ul>
        
        </div>
            <!-- Social Media Links -->
            <div class="social-media">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item"><a href="https://www.instagram.com/smkn64jakarta/" class="text-white"><i class="bi bi-instagram"></i></a></li>
                    <li class="list-inline-item"><a href="https://www.youtube.com/@smkn64jakarta22" class="text-white"><i class="bi bi-youtube"></i></a></li>
                </ul>
            </div>
            <div class="login">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item"><a href="login.php" class="text-white"><i class="bi bi-box-arrow-in-right"></i></a></li>
                </ul>
            </div>
        </div>
        <!-- Logo and School Name -->
        <div class="container mt-3">
             <a class="navbar-brand d-flex flex-column text-white" href="#">
                <div class="d-flex align-items-center">
                <img src="Assets/logo 64.png" alt="Logo" class="img-fluid logo" style="height: 50px;">
                <span class="ms-3 fw-bold">SMK NEGERI 64 JAKARTA</span>
             </div>
                <span class="ms-3">Jl. Mpok Nori, RT.9/RW.3, Bambu Apus, Kec. Cipayung, Kota Jakarta Timur, DKI Jakarta</span>
            </a>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-1">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="profil.php">Profil Sekolah</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="berita.php">Berita</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="hubungi.php">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Berita Dinamis -->
    <div class="container my-5 berita-container">
        <h2 class="text-center text-white mb-5">📰 Berita Terkini dari SMKN 64 Jakarta</h2>
        <div class="row g-4">
            <?php
            $result = mysqli_query($kon, "SELECT * FROM berita ORDER BY tanggal DESC");
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-md-4">
                        <div class="berita-card bg-secondary text-white rounded p-3 h-100 d-flex flex-column">
                            <img
                                src="Assets/<?= htmlspecialchars($row['gambar']) ?>"
                                alt="<?= htmlspecialchars($row['judul']) ?>"
                                class="berita-img img-fluid rounded"
                                style="object-fit: cover; max-height: 180px; width: 100%"
                            />
                            <div class="berita-content mt-3 flex-grow-1 d-flex flex-column">
                                <h5><?= htmlspecialchars($row['judul']) ?></h5>
                                <p class="flex-grow-1"><?= nl2br(htmlspecialchars(substr($row['isi'], 0, 120))) ?>...</p>
                                <a href="detail_berita.php?id=<?= $row['id'] ?>" class="btn btn-light mt-auto align-self-start">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="text-white text-center">Belum ada berita.</p>';
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center text-white py-4 bg-dark">
        <div class="container">
            <p>© 2024 SMK Negeri 64 Jakarta. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
