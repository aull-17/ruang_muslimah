<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Muslimah - Beranda</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div>
            <h1>Ruang Muslimah</h1>
            <small>Pusat Informasi &amp; Kajian Keislaman</small>
        </div>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="jadwal.php">Jadwal Kajian</a>
            <a href="galeri.php">Galeri</a>
            <a href="admin/login.php">Login Admin</a>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Menuntut Ilmu Menuju Jannah</h2>
        <div class="hero">
            <p>Menuntut Ilmu Menuju Jannah ini merupakan sebuah perjalanan untuk mencari, mempelajari, dan mengamalkan ilmu yang bermanfaat sebagai bentuk ibadah kepada Allah SWT. Dengan ilmu, seseorang dapat memahami ajaran agama, membedakan yang benar dan salah, serta menjalani kehidupan sesuai dengan tuntunan Islam.</p>
        </div>

        <h3 class="section-title">Program Unggulan</h3>
        <div class="grid-container" style="margin-bottom: 2.5rem;">
            <div class="card">
                <div class="card-body">
                    <h3>Kajian Fiqih Wanita</h3>
                    <p>Membahas berbagai hukum Islam yang berkaitan dengan kehidupan perempuan, terutama dalam menjalankan ibadah dan kehidupan sehari-hari sebagai seorang muslimah.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3>Tafsir Al-Qur'an</h3>
                    <p>Memahami makna ayat, sebab turunnya ayat (asbabun nuzul), kandungan hukum, nilai akhlak, serta petunjuk Al-Qur'an yang dapat diterapkan dalam kehidupan sehari-hari.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3>Parenting Islami</h3>
                    <p>Membahas bagaimana cara mendidik, membimbing, dan membesarkan anak sesuai dengan ajaran Islam, berdasarkan Al-Qur'an dan Sunnah Rasulullah SAW. Kajian ini bertujuan membantu orang tua dalam membentuk anak yang beriman.</p>
                </div>
            </div>
        </div>

        <h3 class="section-title">Kajian Terbaru</h3>
        <div class="grid-container">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM kajian WHERE jenis = 'jadwal' ORDER BY tanggal ASC LIMIT 3");
            while ($row = mysqli_fetch_assoc($query)) :
            ?>
            <div class="card">
                <img src="images/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['judul']); ?>" class="card-img">
                <div class="card-body">
                    <h3><?= htmlspecialchars($row['judul']); ?></h3>
                    <p><strong>Pemateri:</strong> <?= htmlspecialchars($row['pemateri']); ?></p>
                    <p><strong>Tanggal:</strong> <?= htmlspecialchars($row['tanggal']); ?></p>
                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn">Lihat Detail</a>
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