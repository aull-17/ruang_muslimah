<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/koneksi.php';

$query = "SELECT * FROM kajian ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ruang Muslimah</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
</head>
<body>
    <header>
        <h1>Dashboard Ruang Muslimah</h1>
        <nav>
            <a href="../index.php" target="_blank">Lihat Web</a>
            <a href="tambah.php">Tambah Kajian</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Kelola Data Kajian</h2>
        <p style="margin-bottom: 1rem;">Halo, <strong><?= htmlspecialchars($_SESSION['admin']); ?></strong>! Silakan kelola jadwal dan dokumentasi kajian di bawah ini.</p>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Kajian</th>
                        <th>Pemateri</th>
                        <th>Tanggal & Waktu</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><img src="../images/<?= htmlspecialchars($row['gambar']); ?>" width="70" height="50" style="object-fit: cover; border-radius: 4px;"></td>
                        <td><?= htmlspecialchars($row['judul']); ?></td>
                        <td><?= htmlspecialchars($row['pemateri']); ?></td>
                        <td><?= htmlspecialchars($row['tanggal']); ?><br><small><?= htmlspecialchars($row['waktu']); ?></small></td>
                        <td><?= htmlspecialchars($row['lokasi']); ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return konfirmasiHapus('<?= htmlspecialchars(addslashes($row['judul'])); ?>')">Hapus</a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Belum ada data kajian.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Ruang Muslimah - UAS Pemrograman Web Dasar</p>
    </footer>
</body>
</html>