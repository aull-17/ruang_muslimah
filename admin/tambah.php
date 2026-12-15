<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/koneksi.php';

$error = "";

if (isset($_POST['simpan'])) {
    $judul     = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $pemateri  = mysqli_real_escape_string($conn, trim($_POST['pemateri']));
    $tanggal   = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu     = mysqli_real_escape_string($conn, trim($_POST['waktu']));
    $lokasi    = mysqli_real_escape_string($conn, trim($_POST['lokasi']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));

    $nama_gambar = "foto1.jpg";
    if (!empty($_FILES['gambar']['name'])) {
        $ekstensi_boleh = ['jpg', 'jpeg', 'png', 'webp'];
        $nama_asli = $_FILES['gambar']['name'];
        $tmp_file  = $_FILES['gambar']['tmp_name'];
        $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

        if (in_array($ext, $ekstensi_boleh)) {
            $nama_gambar = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", $nama_asli);
            move_uploaded_file($tmp_file, "../images/" . $nama_gambar);
        } else {
            $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP!";
        }
    }

    if ($error == "") {
        $sql = "INSERT INTO kajian (judul, pemateri, tanggal, waktu, lokasi, deskripsi, gambar)
                VALUES ('$judul', '$pemateri', '$tanggal', '$waktu', '$lokasi', '$deskripsi', '$nama_gambar')";
        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kajian - Ruang Muslimah</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
</head>
<body>
    <header>
        <h1>Tambah Data Kajian</h1>
        <nav>
            <a href="dashboard.php">Kembali ke Dashboard</a>
        </nav>
    </header>

    <div class="container">
        <div class="form-box">
            <h2 class="section-title">Form Tambah Kajian</h2>
            <?php if ($error != "") { ?>
                <div class="alert"><?= htmlspecialchars($error); ?></div>
            <?php } ?>

            <form method="POST" action="" enctype="multipart/form-data" onsubmit="return validasiFormKajian()">
                <div class="form-group">
                    <label for="judul">Judul Kajian</label>
                    <input type="text" id="judul" name="judul" required>
                </div>
                <div class="form-group">
                    <label for="pemateri">Pemateri</label>
                    <input type="text" id="pemateri" name="pemateri" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label for="waktu">Waktu</label>
                    <input type="text" id="waktu" name="waktu" placeholder="Contoh: 09.00 - 11.00 WITA" required>
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label for="gambar">Foto Dokumentasi (Opsional)</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                </div>
                <button type="submit" name="simpan" class="btn" style="width: 100%;">Simpan Kajian</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Ruang Muslimah - UAS Pemrograman Web Dasar</p>
    </footer>
</body>
</html>