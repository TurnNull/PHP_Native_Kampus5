<?php 
    $kirim = $_POST['kirim'];
    $id = $_POST['id_komentar'];
    $nim = $_POST['nim'];
    $tujuan = $_POST['tujuan'];
    $nama = $_POST['nama'];
    $komentar = $_POST['komentar'];

    $sql_simpan = "UPDATE komentar SET nim='$nim', nama='$nama', id_tujuan=$tujuan, komentar='$komentar', tgl_update=CURRENT_TIMESTAMP 
    WHERE id_komentar = $id";

    if($kirim) {
        $hasil = mysqli_query($conn, $sql_simpan);
    }

    if(isset($kirim)) {
        echo "Komentar berhasil diubah<br>";
        echo "<a href='route.php?page=komentar'>Lihat komentar</a>";
    } else {
        echo "Komentar gagal diubah: ". mysqli_error($conn);
    }
?>