<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kegiatan - Ruang Muslimah</title>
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
        <h2 class="section-title">Dokumentasi Kegiatan Ruang Muslimah</h2>
        <div class="grid-container">
            <?php
                $query = mysqli_query($conn, "SELECT id, judul, deskripsi, gambar FROM kajian WHERE jenis = 'galeri' ORDER BY id ASC");
                while ($row = mysqli_fetch_assoc($query)) :
            ?>
            <div class="card">
                    <img src="images/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['judul']); ?>" class="card-img">
                <div class="card-body">
            <h3><?= htmlspecialchars($row['judul']); ?></h3>
        <p><?= htmlspecialchars($row['deskripsi']); ?></p>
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