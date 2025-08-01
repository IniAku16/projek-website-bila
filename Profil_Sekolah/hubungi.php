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
                    <li class="nav-item"><a class="nav-link text-white" href=".php">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>
    </nav>

   <div class="hubungi-container">
    <h1 class="mb-4">Hubungi Kami</h1>
    <p class="lead">Silakan tinggalkan pesan atau pertanyaan Anda melalui formulir di bawah ini.</p>
  </div>

  <!-- Formulir Kontak -->
  <div class="container mt-4">
    <div class="row">
      <div class="col-md-6">
        <form action="#" method="POST">
          <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="pesan" class="form-label">Pesan</label>
            <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
      </div>

      <!-- Google Maps -->
      <div class="col-md-6 mt-4 mt-md-0"> 
        <div class="map-container">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31728.904000244365!2d106.89968478931928!3d-6.326750065947936!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6992cf197fcf21%3A0x68e4df780aafc032!2sSMK%20Negeri%2064%20Jakarta!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid" 
            width="100%" 
            height="300" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
          </iframe>
        </div>
      </div>
    </div>
  </div>
   </div>
    
    <!-- Footer -->
    <footer class="text-center text-white py-4">
        <div class="container">
            <p>© 2024 SMK Negeri 64 Jakarta. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
