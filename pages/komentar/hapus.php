<?php
require_once __DIR__ . '/../../includes/auth_helpers.php';
auth_start();
if (current_role() !== 'admin') {
    auth_deny('Hanya admin yang boleh menghapus komentar.');
}

$id = (int)($_GET['id_komentar'] ?? 0);
if ($id <= 0) {
    auth_deny('ID komentar tidak valid.');
}

$sql_hapus = "DELETE FROM komentar WHERE id_komentar = $id";
$hasil = mysqli_query($conn, $sql_hapus);

if ($hasil) {
    echo "Komentar berhasil dihapus<br>";
    echo "<a href='route.php?page=komentar'>Lihat komentar</a>";
} else {
    echo "Komentar gagal dihapus: " . mysqli_error($conn);
}
?>