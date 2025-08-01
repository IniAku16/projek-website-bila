<?php
session_start();
include 'koneksi.php';

// Jika belum login, redirect ke login.php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Fungsi upload gambar
function uploadGambar($file) {
    $namaFile = $file['name'];
    $tmpName = $file['tmp_name'];
    $error = $file['error'];

    $validExt = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if ($error === 4) return null; // Tidak upload gambar baru

    if (!in_array($ext, $validExt)) {
        echo "<script>alert('Ekstensi file tidak valid!');</script>";
        return false;
    }

    $newName = uniqid() . '.' . $ext;
    move_uploaded_file($tmpName, 'Assets/' . $newName);
    return $newName;
}

// Tambah berita
if (isset($_POST['tambah'])) {
    $judul = mysqli_real_escape_string($kon, $_POST['judul']);
    $isi = mysqli_real_escape_string($kon, $_POST['isi']);
    $gambar = uploadGambar($_FILES['gambar']);

    if ($gambar !== false) {
        $sql = "INSERT INTO berita (judul, isi, gambar, tanggal) VALUES ('$judul', '$isi', '$gambar', NOW())";
        mysqli_query($kon, $sql);
        header('Location: admin_berita.php');
        exit;
    }
}

// Update berita
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $judul = mysqli_real_escape_string($kon, $_POST['judul']);
    $isi = mysqli_real_escape_string($kon, $_POST['isi']);

    $gambarBaru = uploadGambar($_FILES['gambar']);
    if ($gambarBaru === false) {
        // gagal upload gambar baru, abaikan update gambar
    } else if ($gambarBaru === null) {
        $gambarBaru = $_POST['gambar_lama'];
    } else {
        // hapus gambar lama jika ada
        $gambarLama = $_POST['gambar_lama'];
        if ($gambarLama && file_exists('Assets/' . $gambarLama)) {
            unlink('Assets/' . $gambarLama);
        }
    }

    $sql = "UPDATE berita SET judul='$judul', isi='$isi', gambar='$gambarBaru', tanggal=NOW() WHERE id=$id";
    mysqli_query($kon, $sql);
    header('Location: admin_berita.php');
    exit;
}

// Hapus berita
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $result = mysqli_query($kon, "SELECT gambar FROM berita WHERE id=$id");
    $data = mysqli_fetch_assoc($result);
    if ($data && $data['gambar'] && file_exists('Assets/' . $data['gambar'])) {
        unlink('Assets/' . $data['gambar']);
    }
    mysqli_query($kon, "DELETE FROM berita WHERE id=$id");
    header('Location: admin_berita.php');
    exit;
}

// Ambil data edit jika ada
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($kon, "SELECT * FROM berita WHERE id=$id");
    $editData = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Admin Kelola Berita - SMKN 64 Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Kelola Berita</h2>
        <div>
            <span class="me-3">👋 Halo, <?= htmlspecialchars($_SESSION['user']); ?></span>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <!-- Form tambah/edit berita -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $editData ? "Edit Berita" : "Tambah Berita Baru" ?>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editData ? $editData['id'] : '' ?>" />
                <input type="hidden" name="gambar_lama" value="<?= $editData ? $editData['gambar'] : '' ?>" />
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Berita</label>
                    <input type="text" class="form-control" id="judul" name="judul" required value="<?= $editData ? htmlspecialchars($editData['judul']) : '' ?>" />
                </div>
                <div class="mb-3">
                    <label for="isi" class="form-label">Isi Berita</label>
                    <textarea class="form-control" id="isi" name="isi" rows="5" required><?= $editData ? htmlspecialchars($editData['isi']) : '' ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar <?= $editData ? "(kosongkan jika tidak ingin ganti)" : "" ?></label>
                    <input class="form-control" type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.gif" <?= $editData ? "" : "required" ?> />
                    <?php if ($editData && $editData['gambar']) : ?>
                        <img src="Assets/<?= $editData['gambar'] ?>" alt="Gambar Berita" class="img-thumbnail mt-2" style="max-width: 200px;" />
                    <?php endif; ?>
                </div>
                <button type="submit" name="<?= $editData ? "update" : "tambah" ?>" class="btn btn-primary">
                    <?= $editData ? "Update Berita" : "Tambah Berita" ?>
                </button>
                <?php if ($editData) : ?>
                    <a href="admin_berita.php" class="btn btn-secondary ms-2">Batal</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Tabel daftar berita -->
    <h3>Daftar Berita</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Gambar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $result = mysqli_query($kon, "SELECT * FROM berita ORDER BY tanggal DESC");
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<tr>';
                    echo '<td>' . $no++ . '</td>';
                    echo '<td>' . htmlspecialchars($row['judul']) . '</td>';
                    echo '<td><img src="Assets/' . $row['gambar'] . '" alt="gambar" style="width:100px;"></td>';
                    echo '<td>' . $row['tanggal'] . '</td>';
                    echo '<td>
                        <a href="admin_berita.php?edit=' . $row['id'] . '" class="btn btn-warning btn-sm">Edit</a>
                        <a href="admin_berita.php?hapus=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin hapus berita ini?\')">Hapus</a>
                    </td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="5" class="text-center">Belum ada berita.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
