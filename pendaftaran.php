<?php session_start(); ?>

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
    rel="stylesheet" />

  <!-- Font Awesome -->
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
    rel="stylesheet" />

  <!-- Libraries Stylesheet -->
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

  <!-- Customized Bootstrap Stylesheet -->
  <link href="css/style.css" rel="stylesheet" />
</head>

<body>
  <!-- Topbar Start -->
  <div class="container-fluid d-none d-lg-block">
    <div class="row align-items-center py-4 px-xl-5">
      <div class="col-lg-3">
        <a
          href="index.html"
          class="text-decoration-none d-flex align-items-center">
          <img
            src="img/Logo SD PAS.png"
            alt="Logo SD Purba Adhi Suta"
            class="img-fluid mr-2"
            style="max-height: 60px" />
          <h5 class="m-0 text-primary font-weight-bold">
            SD Purba Adhi Suta
          </h5>
        </a>
      </div>

      <div class="col-lg-3 text-right">
        <div class="d-inline-flex align-items-center">
          <i class="fa fa-2x fa-map-marker-alt text-primary mr-3"></i>
          <div class="text-left">
            <h6 class="font-weight-semi-bold mb-1">Alamat</h6>
            <small>Jl. Letjen S Parman No.19, Bancar, Purbalingga</small>
          </div>
        </div>
      </div>
      <div class="col-lg-3 text-right">
        <div class="d-inline-flex align-items-center">
          <i class="fa fa-2x fa-envelope text-primary mr-3"></i>
          <div class="text-left">
            <h6 class="font-weight-semi-bold mb-1">Email</h6>
            <small>sdpurbaadhisuta10@gmail.con</small>
          </div>
        </div>
      </div>
      <div class="col-lg-3 text-right">
        <div class="d-inline-flex align-items-center">
          <i class="fa fa-2x fa-phone text-primary mr-3"></i>
          <div class="text-left">
            <h6 class="font-weight-semi-bold mb-1">Telepon</h6>
            <small>(0281)894055</small>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Topbar End -->

  <!-- Navbar Start -->
  <div class="container-fluid">
    <div class="row border-top px-xl-5">
      <div class="col-lg-3 d-none d-lg-block"></div>
      <div class="col-lg-9">
        <nav
          class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
          <a href="" class="text-decoration-none d-block d-lg-none">
            <h1 class="m-0">
              <span class="text-primary">SD Purba Adhi Suta</span>
            </h1>
          </a>
          <button
            type="button"
            class="navbar-toggler"
            data-toggle="collapse"
            data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div
            class="collapse navbar-collapse justify-content-between"
            id="navbarCollapse">
            <div class="navbar-nav py-0">
              <a href="index.html" class="nav-item nav-link">Home</a>
              <a href="profil.html" class="nav-item nav-link">Profil</a>
              <a href="fasilitas.html" class="nav-item nav-link">Fasilitas</a>
              <a href="program.html" class="nav-item nav-link">Program</a>
              <a href="kontak.html" class="nav-item nav-link">Kontak</a>
            </div>
            <a
              class="btn btn-primary py-2 px-4 ml-auto d-none d-lg-block"
              href="login.php">Login Admin</a>
          </div>
        </nav>
      </div>
    </div>
  </div>
  <!-- Navbar End -->

  <!-- Header Start -->
  <div class="container-fluid page-header" style="margin-bottom: 90px">
    <div class="container">
      <div
        class="d-flex flex-column justify-content-center"
        style="min-height: 300px">
        <h3 class="display-4 text-white text-uppercase">
          Pendaftaran Siswa Baru
        </h3>
        <div class="d-inline-flex text-white">
          <p class="m-0 text-uppercase">
            <a class="text-white" href="">Home</a>
          </p>
          <i class="fa fa-angle-double-right pt-1 px-3"></i>
          <p class="m-0 text-uppercase">Pendaftaran Siswa Baru</p>
        </div>
      </div>
    </div>
  </div>
  <!-- Header End -->

  <!-- Pendaftaran Siswa Baru Start -->
  <div class="container-fluid py-5">
    <div class="container py-5">
      <div class="text-center mb-5">
        <h5
          class="text-primary text-uppercase mb-3"
          style="letter-spacing: 5px">
          Pendaftaran Siswa Baru
        </h5>
        <h1>Formulir Pendaftaran SD Purba Adhi Suta</h1>
        <p class="text-muted">
          Silakan isi data di bawah ini dengan benar untuk proses pendaftaran
          siswa baru tahun ajaran ini.
        </p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <!-- FORM START -->
          <form
            action="php/pendaftaran_proses.php"
            method="POST"
            enctype="multipart/form-data">
            <!-- Data Siswa -->
            <h4 class="text-primary mb-3">Data Siswa</h4>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input
                  type="text"
                  class="form-control"
                  name="nama_lengkap"
                  id="nama_lengkap"
                  placeholder="Masukkan nama lengkap"
                  required />
              </div>

              <div class="col-md-6 mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select
                  class="form-select"
                  name="jenis_kelamin"
                  id="jenis_kelamin"
                  required>
                  <option value="">-- Pilih Jenis Kelamin --</option>
                  <option value="Laki-laki">Laki-laki</option>
                  <option value="Perempuan">Perempuan</option>
                </select>
              </div>

              <div class="col-md-6 mb-3">
                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                <input
                  type="text"
                  class="form-control"
                  name="tempat_lahir"
                  id="tempat_lahir"
                  placeholder="Masukkan tempat lahir"
                  required />
              </div>

              <div class="col-md-6 mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input
                  type="date"
                  class="form-control"
                  name="tanggal_lahir"
                  id="tanggal_lahir"
                  required />
              </div>

              <div class="col-md-6 mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input
                  type="text"
                  class="form-control"
                  name="nik"
                  id="nik"
                  placeholder="Masukkan NIK (opsional)" />
              </div>

              <div class="col-md-6 mb-3">
                <label for="asal_tk" class="form-label">Asal TK</label>
                <input
                  type="text"
                  class="form-control"
                  name="asal_tk"
                  id="asal_tk"
                  placeholder="Masukkan asal TK (opsional)" />
              </div>

              <div class="col-12 mb-3">
                <label for="alamat_lengkap" class="form-label">Alamat Lengkap</label>
                <textarea
                  class="form-control"
                  name="alamat_lengkap"
                  id="alamat_lengkap"
                  rows="3"
                  placeholder="Masukkan alamat lengkap siswa"
                  required></textarea>
              </div>
            </div>

            <!-- Data Orang Tua / Wali -->
            <h4 class="text-primary mt-4 mb-3">Data Orang Tua / Wali</h4>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="nama_ayah" class="form-label">Nama Ayah</label>
                <input
                  type="text"
                  class="form-control"
                  name="nama_ayah"
                  id="nama_ayah"
                  placeholder="Masukkan nama ayah"
                  required />
              </div>
              <div class="col-md-6 mb-3">
                <label for="nama_ibu" class="form-label">Nama Ibu</label>
                <input
                  type="text"
                  class="form-control"
                  name="nama_ibu"
                  id="nama_ibu"
                  placeholder="Masukkan nama ibu"
                  required />
              </div>
              <div class="col-md-6 mb-3">
                <label for="pekerjaan_ortu" class="form-label">Pekerjaan Orang Tua</label>
                <input
                  type="text"
                  class="form-control"
                  name="pekerjaan_ortu"
                  id="pekerjaan_ortu"
                  placeholder="Masukkan pekerjaan orang tua"
                  required />
              </div>
              <div class="col-md-6 mb-3">
                <label for="no_hp_ortu" class="form-label">Nomor HP Orang Tua</label>
                <input
                  type="text"
                  class="form-control"
                  name="no_hp_ortu"
                  id="no_hp_ortu"
                  placeholder="Contoh: 081234567890"
                  required />
              </div>
            </div>

            <!-- Upload Dokumen -->
            <h4 class="text-primary mt-4 mb-3">Upload Dokumen (Opsional)</h4>
            <div class="row">
              <div class="col-md-4 mb-3">
                <label for="akta_kelahiran" class="form-label">Akta Kelahiran</label>
                <input
                  type="file"
                  class="form-control"
                  name="akta_kelahiran"
                  id="akta_kelahiran" />
              </div>
              <div class="col-md-4 mb-3">
                <label for="kk" class="form-label">Kartu Keluarga</label>
                <input
                  type="file"
                  class="form-control"
                  name="kk"
                  id="kk" />
              </div>
              <div class="col-md-4 mb-3">
                <label for="pas_foto" class="form-label">Pas Foto</label>
                <input
                  type="file"
                  class="form-control"
                  name="pas_foto"
                  id="pas_foto" />
              </div>
            </div>

            <!-- Tombol Submit -->
            <div class="text-center mt-4">
              <button type="submit" class="btn btn-primary px-5 py-2">
                Kirim Pendaftaran
              </button>
            </div>
          </form>
          <!-- FORM END -->
        </div>
      </div>
    </div>
  </div>
  <!-- Pendaftaran Siswa Baru End -->


  <!-- Footer Start -->
  <div class="container-fluid bg-dark text-white pt-5 pb-4 px-sm-3 px-lg-5">
    <div class="row">
      <!-- Identitas Sekolah -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="d-flex align-items-center mb-3">
          <img
            src="img/Logo SD PAS.png"
            alt="Logo SD Purba Adhi Suta"
            style="max-height: 60px"
            class="mr-3" />
          <h5 class="text-white font-weight-bold mb-0">SD Purba Adhi Suta</h5>
        </div>
        <p class="mb-3">
          Sekolah Dasar inklusi yang berkomitmen menciptakan lingkungan
          belajar ramah, menyenangkan, dan memfasilitasi setiap potensi anak
          untuk tumbuh optimal.
        </p>
        <div class="d-flex">
          <a class="btn btn-outline-light btn-square mr-2" href="https://www.facebook.com/share/1LmtnNxAau/"><i class="fab fa-facebook-f"></i></a>
          <a class="btn btn-outline-light btn-square mr-2" href="https://www.instagram.com/sdpurbaadhisuta?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fab fa-instagram"></i></a>
          <a class="btn btn-outline-light btn-square mr-2" href="https://youtube.com/@sdpurbaadhisuta2658?si=rQhF0OvvIp5md_ht"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Navigasi Cepat -->
      <div class="col-lg-4 col-md-6 mb-4">
        <h5
          class="text-uppercase text-warning mb-4"
          style="letter-spacing: 3px">
          Navigasi
        </h5>
        <div class="d-flex flex-column">
          <a class="text-white mb-2" href="index.html"><i class="fa fa-angle-right mr-2"></i>Home</a>
          <a class="text-white mb-2" href="profil.html"><i class="fa fa-angle-right mr-2"></i>Profil Sekolah</a>
          <a class="text-white mb-2" href="fasilitas.html"><i class="fa fa-angle-right mr-2"></i>Fasilitas</a>
          <a class="text-white mb-2" href="program.html"><i class="fa fa-angle-right mr-2"></i>Program</a>
          <a class="text-white" href="kontak.html"><i class="fa fa-angle-right mr-2"></i>Kontak</a>
        </div>
      </div>

      <!-- Kontak -->
      <div class="col-lg-4 col-md-12 mb-4">
        <h5
          class="text-uppercase text-warning mb-4"
          style="letter-spacing: 3px">
          Hubungi Kami
        </h5>
        <p class="mb-2">
          <i class="fa fa-map-marker-alt mr-2"></i>Jl. Letjen S. Parman No.19,
          Bancar, Purbalingga
        </p>
        <p class="mb-2"><i class="fa fa-phone-alt mr-2"></i>(0281) 894055</p>
        <p class="mb-2">
          <i class="fa fa-envelope mr-2"></i>sdpurbaadhisuta10@gmail.com
        </p>
        <p class="mb-2">
          <i class="fa fa-clock mr-2"></i>Senin – Jumat: 07.00 – 14.00
        </p>
      </div>
    </div>

    <!-- Copyright -->
    <div class="border-top mt-4 pt-3 text-center">
      <p class="m-0">
        &copy; 2025 <strong>SD Purba Adhi Suta</strong>. All Rights Reserved.
        <br />
        Developed by <span class="text-warning">Eris Rinaldi</span>
      </p>
    </div>
  </div>
  <!-- Footer End -->

  <!-- Back to Top -->
  <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>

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