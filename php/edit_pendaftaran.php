<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil data berdasarkan ID yang dikirim lewat URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='../dashboard.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='../dashboard.php';</script>";
    exit;
}

// Proses update data
if (isset($_POST['update'])) {
    $namaLengkap     = $_POST['nama_lengkap'];
    $jenisKelamin    = $_POST['jenis_kelamin'];
    $tempatLahir     = $_POST['tempat_lahir'];
    $tanggalLahir    = $_POST['tanggal_lahir'];
    $nik             = $_POST['nik'];
    $asalTk          = $_POST['asal_tk'];
    $alamatLengkap   = $_POST['alamat_lengkap'];
    $namaAyah        = $_POST['nama_ayah'];
    $namaIbu         = $_POST['nama_ibu'];
    $pekerjaanOrtu   = $_POST['pekerjaan_ortu'];
    $noHpOrtu        = $_POST['no_hp_ortu'];

    $update = mysqli_query($koneksi, "UPDATE pendaftaran SET
        nama_lengkap='$namaLengkap',
        jenis_kelamin='$jenisKelamin',
        tempat_lahir='$tempatLahir',
        tanggal_lahir='$tanggalLahir',
        nik='$nik',
        asal_tk='$asalTk',
        alamat_lengkap='$alamatLengkap',
        nama_ayah='$namaAyah',
        nama_ibu='$namaIbu',
        pekerjaan_ortu='$pekerjaanOrtu',
        no_hp_ortu='$noHpOrtu'
        WHERE id='$id'
    ");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='../dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Edit Data Siswa - SD Purba Adhi Suta</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />

  <link href="../img/Logo SD PAS.png" rel="icon" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
  <link href="../lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />
  <link href="../css/style.css" rel="stylesheet" />
</head>

<body class="bg-light">

  <div class="container py-5">
    <div class="card shadow-lg border-0 rounded-lg">
      <div class="card-header bg-primary text-white text-center">
        <h3 class="m-0">Edit Data Pendaftaran</h3>
      </div>
      <div class="card-body p-4">
        <form method="POST">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap']; ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select" required>
                <option value="Laki-laki" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= $data['jenis_kelamin']=='Perempuan'?'selected':''; ?>>Perempuan</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir']; ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir']; ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">NIK</label>
              <input type="text" name="nik" value="<?= $data['nik']; ?>" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Asal TK</label>
              <input type="text" name="asal_tk" value="<?= $data['asal_tk']; ?>" class="form-control">
            </div>
            <div class="col-12 mb-3">
              <label class="form-label fw-bold">Alamat Lengkap</label>
              <textarea name="alamat_lengkap" class="form-control" rows="3" required><?= $data['alamat_lengkap']; ?></textarea>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Nama Ayah</label>
              <input type="text" name="nama_ayah" value="<?= $data['nama_ayah']; ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Nama Ibu</label>
              <input type="text" name="nama_ibu" value="<?= $data['nama_ibu']; ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Pekerjaan Orang Tua</label>
              <input type="text" name="pekerjaan_ortu" value="<?= $data['pekerjaan_ortu']; ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Nomor HP Orang Tua</label>
              <input type="text" name="no_hp_ortu" value="<?= $data['no_hp_ortu']; ?>" class="form-control" required>
            </div>
          </div>
          <div class="text-center mt-4">
            <button type="submit" name="update" class="btn btn-primary px-5 py-2 me-2">Simpan Perubahan</button>
            <a href="../dashboard.php" class="btn btn-secondary px-4 py-2">Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
  <script src="../lib/easing/easing.min.js"></script>
  <script src="../lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="../js/main.js"></script>
</body>
</html>
