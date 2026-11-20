<?php
// koneksi ke database
include 'koneksi.php';

// ambil data dari form
$namaLengkap = $_POST['nama_lengkap'];
$jenisKelamin = $_POST['jenis_kelamin'];
$tempatLahir = $_POST['tempat_lahir'];
$tanggalLahir = $_POST['tanggal_lahir'];
$nik = $_POST['nik'];
$asalTk = $_POST['asal_tk'];
$alamatLengkap = $_POST['alamat_lengkap'];
$namaAyah = $_POST['nama_ayah'];
$namaIbu = $_POST['nama_ibu'];
$pekerjaanOrangTua = $_POST['pekerjaan_ortu'];
$noHpOrtu = $_POST['no_hp_ortu'];

// handle upload file
$folder = "../uploads/";
if (!is_dir($folder)) {
  mkdir($folder, 0777, true);
}

// fungsi bantu upload file
function uploadFile($fileInputName, $folder) {
  if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] == 0) {
    $fileName = time() . "_" . basename($_FILES[$fileInputName]['name']);
    $targetPath = $folder . $fileName;
    if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetPath)) {
      return $fileName;
    }
  }
  return null;
}

$aktaKelahiran = uploadFile('akta_kelahiran', $folder);
$kk = uploadFile('kk', $folder);
$pasFoto = uploadFile('pas_foto', $folder);

// query simpan ke database
$query = "INSERT INTO pendaftaran (
  nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, nik, asal_tk, alamat_lengkap,
  nama_ayah, nama_ibu, pekerjaan_ortu, no_hp_ortu,
  akta_kelahiran, kk, pas_foto
) VALUES (
  '$namaLengkap', '$jenisKelamin', '$tempatLahir', '$tanggalLahir', '$nik', '$asalTk', '$alamatLengkap',
  '$namaAyah', '$namaIbu', '$pekerjaanOrangTua', '$noHpOrtu',
  '$aktaKelahiran', '$kk', '$pasFoto'
)";

if (mysqli_query($koneksi, $query)) {
  echo "<script>
          alert('Pendaftaran berhasil dikirim!');
          window.location.href = '../pendaftaran.php';
        </script>";
} else {
  echo "<script>
          alert('Terjadi kesalahan: " . mysqli_error($koneksi) . "');
          window.history.back();
        </script>";
}

mysqli_close($koneksi);
?>
