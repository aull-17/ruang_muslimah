<?php
include 'config/koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT * FROM kajian WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: jadwal.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['judul']); ?> - Ruang Muslimah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Ruang Muslimah</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="jadwal.php">Jadwal Kajian</a>
            <a href="galeri.php">Galeri</a>
            <a href="admin/login.php">Login Admin</a>
        </nav>
    </header>

    <div class="container">
        <div class="card" style="max-width: 750px; margin: 0 auto;">
            <img src="images/<?= htmlspecialchars($data['gambar']); ?>" alt="Detail Kajian" class="card-img" style="height: 320px;">
            <div class="card-body">
                <h2><?= htmlspecialchars($data['judul']); ?></h2>
                <hr style="margin: 1rem 0; border: 0; border-top: 1px solid var(--accent-color);">
                <p><strong>Pemateri:</strong> <?= htmlspecialchars($data['pemateri']); ?></p>
                <p><strong>Tanggal & Waktu:</strong> <?= htmlspecialchars($data['tanggal']); ?> | <?= htmlspecialchars($data['waktu']); ?></p>
                <p><strong>Lokasi:</strong> <?= htmlspecialchars($data['lokasi']); ?></p>
                <br>
                <p><?= nl2br(htmlspecialchars($data['deskripsi'])); ?></p>
                <br>
                <a href="jadwal.php" class="btn">Kembali ke Daftar Kajian</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Ruang Muslimah - UAS Pemrograman Web Dasar</p>
    </footer>
</body>
</html>