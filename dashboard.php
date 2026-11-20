<?php
session_start();
include 'php/koneksi.php';

// Pastikan admin sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pendaftaran WHERE id = '$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='dashboard.php';</script>";
    exit;
}

// Ambil semua data pendaftar
$query = mysqli_query($koneksi, "SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>SD Purba Adhi Suta - Membangun Tunas Bangsa Berkarakter</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="Free HTML Templates" name="keywords" />
    <meta content="Free HTML Templates" name="description" />

    <!-- Favicon -->
    <link href="img/Logo SD PAS.png" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Font Awesome -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
      rel="stylesheet"
    />

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />
  </head>
  <body>
    <!-- Dashboard Admin Start -->
    <div class="container-fluid py-5">
      <div class="container-fluid">
        <div class="row">
          <!-- Sidebar -->
          <div class="col-lg-3 col-md-4 bg-dark text-white p-4 rounded">
            <h4 class="text-center mb-4">Admin Panel</h4>
            <ul class="nav flex-column">
              <li class="nav-item mb-2">
                <a href="#" class="nav-link text-white active bg-primary rounded py-2 px-3">
                  <i class="fa fa-user-graduate me-2"></i>Data Pendaftaran
                </a>
              </li>
              <li class="nav-item mb-2">
                <a href="index.html" class="nav-link text-white py-2 px-3">
                  <i class="fa fa-home me-2"></i>Kembali ke Website
                </a>
              </li>
              <li class="nav-item">
                <a href="php/logout.php" class="nav-link text-white py-2 px-3">
                  <i class="fa fa-sign-out-alt me-2"></i>Logout
                </a>
              </li>
            </ul>
          </div>

          <!-- Main Content -->
          <div class="col-lg-9 col-md-8 bg-light rounded shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h3 class="text-primary">Data Pendaftaran Siswa Baru</h3>
            </div>

            <!-- Table Data -->
            <div class="table-responsive">
              <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-primary">
                  <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Jenis Kelamin</th>
                    <th>TTL</th>
                    <th>Alamat</th>
                    <th>Orang Tua</th>
                    <th>No. HP</th>
                    <th>Tgl Daftar</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  while ($row = mysqli_fetch_assoc($query)) :
                  ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                    <td><?= htmlspecialchars($row['tempat_lahir']) . ', ' . htmlspecialchars($row['tanggal_lahir']); ?></td>
                    <td><?= htmlspecialchars($row['alamat_lengkap']); ?></td>
                    <td><?= htmlspecialchars($row['nama_ayah']); ?></td>
                    <td><?= htmlspecialchars($row['no_hp_ortu']); ?></td>
                    <td><?= htmlspecialchars($row['tanggal_daftar']); ?></td>
                    <td>
                      <a href="php/edit_pendaftaran.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning me-2">
                        <i class="fa fa-edit"></i>
                      </a>
                      <a href="dashboard.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                        <i class="fa fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                  <?php endwhile; ?>
                  <?php if (mysqli_num_rows($query) == 0): ?>
                    <tr><td colspan="9" class="text-muted">Belum ada data pendaftaran.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Dashboard Admin End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"
      ><i class="fa fa-angle-double-up"></i
    ></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
  </body>
</html>
