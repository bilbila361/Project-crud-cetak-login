<?php 
include_once __DIR__ . "/koneksi.php";

if (!isset($koneksi)) {
    die("Koneksi database tidak tersedia");
}

// fungsi sanitasi
function bersih($data){ 
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8'); 
}

// ambil data
$xnim   = bersih($_POST['nim'] ?? ''); 
$xnama  = bersih($_POST['nama'] ?? ''); 
$xtempatLahir  = bersih($_POST['tempatLahir'] ?? ''); 
$xtanggalLahir = bersih($_POST['tanggalLahir'] ?? ''); 
$xjmlSaudara   = bersih($_POST['jmlSaudara'] ?? ''); 
$xalamat = bersih($_POST['alamat'] ?? ''); 
$xkota   = bersih($_POST['kota'] ?? ''); 
$xjk     = bersih($_POST['jk'] ?? ''); 
$xstatusKeluarga = bersih($_POST['statusKeluarga'] ?? ''); 

$xhobi  = isset($_POST['hobi']) ? implode(",", $_POST['hobi']) : ""; 
$xemail = bersih($_POST['email'] ?? ''); 
$xraw_password = $_POST['password'] ?? '';

// validasi password
if (strlen($xraw_password) < 10) {
    die("Password minimal 10 karakter");
}

$hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);

// query
$sql1 = "INSERT INTO mhs 
(nim,nama,tempatLahir,tanggalLahir,jmlSaudara,alamat,kota,jenisKelamin,statusKeluarga,hobi,email,pass)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $koneksi->prepare($sql1);
if (!$stmt) {
    die("Prepare gagal: " . $koneksi->error);
}

$stmt->bind_param(
    "ssssssssssss",
    $xnim,
    $xnama,
    $xtempatLahir,
    $xtanggalLahir,
    $xjmlSaudara,
    $xalamat,
    $xkota,
    $xjk,
    $xstatusKeluarga,
    $xhobi,
    $xemail,
    $hashed_password
);

if ($stmt->execute()) {
    echo "Data berhasil disimpan<br>";
    echo "<a href='tampilDataMhs.php'>Lihat Data</a>";
} else {
    echo "Execute error: " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>
