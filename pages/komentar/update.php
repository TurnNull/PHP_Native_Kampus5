<?php
require_once __DIR__ . '/../../includes/auth_helpers.php';
auth_start();

$kirim = $_POST['kirim'] ?? null;
$id = (int)($_POST['id_komentar'] ?? 0);
$nim = $_POST['nim'] ?? '';
$tujuan = (int)($_POST['tujuan'] ?? 0);
$nama = $_POST['nama'] ?? '';
$komentar = $_POST['komentar'] ?? '';

if ($id <= 0) {
    auth_deny('ID komentar tidak valid.');
}

// Ownership check for pegawai: only allow edit if original nim matches session username
if (current_role() === 'pegawai') {
    $resOri = mysqli_query($conn, "SELECT nim FROM komentar WHERE id_komentar = $id");
    $rowOri = $resOri ? mysqli_fetch_assoc($resOri) : null;
    $sessionUser = $_SESSION['user']['username'] ?? '';
    if (!$rowOri || $rowOri['nim'] !== $sessionUser) {
        auth_deny('Anda tidak berhak mengedit komentar ini.');
    }
}

$sql_simpan = "UPDATE komentar SET nim='" . mysqli_real_escape_string($conn, $nim) . "', nama='" . mysqli_real_escape_string($conn, $nama) . "', id_tujuan=$tujuan, komentar='" . mysqli_real_escape_string($conn, $komentar) . "', tgl_update=CURRENT_TIMESTAMP WHERE id_komentar = $id";

if ($kirim) {
    $hasil = mysqli_query($conn, $sql_simpan);
}

if ($kirim && isset($hasil) && $hasil) {
    echo "Komentar berhasil diubah<br>";
    echo "<a href='index.php?page=komentar'>Lihat komentar</a>";
} else {
    echo "Komentar gagal diubah: " . mysqli_error($conn);
}
?>