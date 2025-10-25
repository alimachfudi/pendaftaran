<?php
include "config.php";

// ambil data dari POST
$nama          = $_POST['nama'];
$tempat_lahir  = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$nik           = $_POST['nik'];
$agama         = $_POST['agama'];
$alamat        = $_POST['alamat'];
$telp          = $_POST['telp'];
$email         = $_POST['email'];

$ayah          = $_POST['ayah'];
$ibu           = $_POST['ibu'];
$pekerjaan_ot  = $_POST['pekerjaan_orangtua'];
$pendidikan_ot = $_POST['pendidikan_orangtua'];
$alamat_ot     = $_POST['alamat_orangtua'];
$telp_ot       = $_POST['telp_orangtua'];
$pendapatan_ot = $_POST['pendapatan_orangtua'];

$asal_sekolah  = $_POST['asal_sekolah'];
$alamat_sekolah= $_POST['alamat_sekolah'];
$jurusan_sekolah = $_POST['jurusan_sekolah'];
$tahun_lulus   = $_POST['tahun_lulus'];
$no_ijazah     = $_POST['no_ijazah'];
$pilihan1      = $_POST['pilihan1'];
$pilihan2      = $_POST['pilihan2'];
$jalur_masuk   = $_POST['jalur_masuk'];

// upload file (simpan path)
$uploadDir = "uploads/";
if(!is_dir($uploadDir)) mkdir($uploadDir);

function uploadFile($field, $uploadDir) {
    if(isset($_FILES[$field]) && $_FILES[$field]['error'] == 0) {
        $target = $uploadDir . time() . "_" . basename($_FILES[$field]['name']);
        if(move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
            return $target;
        }
    }
    return null;
}

$foto        = uploadFile('foto', $uploadDir);
$scan_ktp    = uploadFile('scan_ktp', $uploadDir);
$scan_ijazah = uploadFile('scan_ijazah', $uploadDir);
$nilai_rapor = uploadFile('nilai_rapor', $uploadDir);
$sertifikat  = uploadFile('sertifikat', $uploadDir);

$tanda_tangan= $_POST['ttdName'];
$agree       = isset($_POST['agree']) ? 1 : 0;

// simpan ke DB
$stmt = $conn->prepare("INSERT INTO mahasiswa 
    (nama, tempat_lahir, tanggal_lahir, jenis_kelamin, nik, agama, alamat, telp, email,
    ayah, ibu, pekerjaan_orangtua, pendidikan_orangtua, alamat_orangtua, telp_orangtua, pendapatan_orangtua,
    asal_sekolah, alamat_sekolah, jurusan_sekolah, tahun_lulus, no_ijazah, pilihan1, pilihan2, jalur_masuk,
    foto, scan_ktp, scan_ijazah, nilai_rapor, sertifikat,
    tanda_tangan, agree)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

$stmt->bind_param("ssssssssssssssssssisssssssssssi",
    $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $nik, $agama, $alamat, $telp, $email,
    $ayah, $ibu, $pekerjaan_ot, $pendidikan_ot, $alamat_ot, $telp_ot, $pendapatan_ot,
    $asal_sekolah, $alamat_sekolah, $jurusan_sekolah, $tahun_lulus, $no_ijazah, $pilihan1, $pilihan2, $jalur_masuk,
    $foto, $scan_ktp, $scan_ijazah, $nilai_rapor, $sertifikat,
    $tanda_tangan, $agree
);

if($stmt->execute()){
    echo "Data berhasil disimpan.";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
