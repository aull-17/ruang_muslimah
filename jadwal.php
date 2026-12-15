<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kajian - Ruang Muslimah</title>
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
        <h2 class="section-title">Daftar Jadwal Kajian Muslimah</h2>
        <div class="grid-container">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM kajian WHERE jenis = 'jadwal' ORDER BY tanggal ASC");
            while ($row = mysqli_fetch_assoc($query)) :
            ?>
            <div class="card">
                <img src="images/<?= htmlspecialchars($row['gambar']); ?>" alt="Foto Kajian" class="card-img">
                <div class="card-body">
                    <h3><?= htmlspecialchars($row['judul']); ?></h3>
                    <p><strong>Pemateri:</strong> <?= htmlspecialchars($row['pemateri']); ?></p>
                    <p><strong>Waktu:</strong> <?= htmlspecialchars($row['tanggal']); ?> (<?= htmlspecialchars($row['waktu']); ?>)</p>
                    <p><strong>Lokasi:</strong> <?= htmlspecialchars($row['lokasi']); ?></p>
                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn">Baca Selengkapnya</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Ruang Muslimah - UAS Pemrograman Web Dasar</p>
    </footer>
</body>
</html>