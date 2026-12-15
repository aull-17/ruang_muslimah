<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM kajian WHERE id = $id");

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: dashboard.php");
    exit;
}
$data = mysqli_fetch_assoc($result);

$error = "";

if (isset($_POST['update'])) {
    $judul     = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $pemateri  = mysqli_real_escape_string($conn, trim($_POST['pemateri']));
    $tanggal   = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $waktu     = mysqli_real_escape_string($conn, trim($_POST['waktu']));
    $lokasi    = mysqli_real_escape_string($conn, trim($_POST['lokasi']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));

    $nama_gambar = $data['gambar'];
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
        $sql = "UPDATE kajian SET
                judul = '$judul',
                pemateri = '$pemateri',
                tanggal = '$tanggal',
                waktu = '$waktu',
                lokasi = '$lokasi',
                deskripsi = '$deskripsi',
                gambar = '$nama_gambar'
                WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Gagal mengupdate data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kajian - Ruang Muslimah</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
</head>
<body>
    <header>
        <h1>Edit Data Kajian</h1>
        <nav>
            <a href="dashboard.php">Kembali ke Dashboard</a>
        </nav>
    </header>

    <div class="container">
        <div class="form-box">
            <h2 class="section-title">Form Edit Kajian</h2>
            <?php if ($error != "") { ?>
                <div class="alert"><?= htmlspecialchars($error); ?></div>
            <?php } ?>

            <form method="POST" action="" enctype="multipart/form-data" onsubmit="return validasiFormKajian()">
                <div class="form-group">
                    <label for="judul">Judul Kajian</label>
                    <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($data['judul']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="pemateri">Pemateri</label>
                    <input type="text" id="pemateri" name="pemateri" value="<?= htmlspecialchars($data['pemateri']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($data['tanggal']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="waktu">Waktu</label>
                    <input type="text" id="waktu" name="waktu" value="<?= htmlspecialchars($data['waktu']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" value="<?= htmlspecialchars($data['lokasi']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Gambar Saat Ini</label><br>
                    <img src="../images/<?= htmlspecialchars($data['gambar']); ?>" width="120" style="border-radius: 6px; margin-bottom: 0.5rem;">
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                </div>
                <button type="submit" name="update" class="btn" style="width: 100%;">Update Kajian</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Ruang Muslimah - UAS Pemrograman Web Dasar</p>
    </footer>
</body>
</html>