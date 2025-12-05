<?php
<?php
// Tangkap data dari form
$nama = $_POST['nama'] ?? '';
$nik = $_POST['nik'] ?? '';
$tl = $_POST['tl'] ?? '';
$perkawinan = $_POST['perkawinan'] ?? '';
$dealer = $_POST['dealer'] ?? '';
$merk = $_POST['merk'] ?? '';
$model = $_POST['model'] ?? '';
$tipe = $_POST['tipe'] ?? '';
$warna = $_POST['warna'] ?? '';
$harga = $_POST['harga'] ?? '';
$asuransi = $_POST['asuransi'] ?? '';
$dp = $_POST['dp'] ?? '';
$kredit = $_POST['kredit'] ?? '';
$angsuran = $_POST['angsuran'] ?? '';

// Tampilkan data (sementara)
echo "<h2>Data Pengajuan</h2>";
echo "Nama: $nama <br>";
echo "NIK: $nik <br>";
echo "Tanggal Lahir: $tl <br>";
echo "Status Perkawinan: $perkawinan <br>";
echo "Dealer: $dealer <br>";
echo "Merk: $merk <br>";
echo "Model: $model <br>";
echo "Tipe: $tipe <br>";
echo "Warna: $warna <br>";
echo "Harga: $harga <br>";
echo "Asuransi: $asuransi <br>";
echo "Down Payment: $dp <br>";
echo "Lama Kredit: $kredit bulan <br>";
echo "Angsuran/Bulan: $angsuran <br>";
?>


?>