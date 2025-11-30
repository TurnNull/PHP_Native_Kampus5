<?php 
    $kirim = $_POST['kirim'];
    $id = $_POST['id_tujuan'];
    $nama_tujuan = $_POST['nama_tujuan'];

    $sql_simpan = "UPDATE tujuan SET nama_tujuan='$nama_tujuan' WHERE id_tujuan = $id";

    if($kirim) {
        $hasil = mysqli_query($conn, $sql_simpan);
    }

    if(isset($kirim)) {
        echo "Tujuan berhasil diubah<br>";
        echo "<a href='index.php?page=tujuan'>Lihat tujuan</a>";
    } else {
        echo "Tujuan gagal diubah: ". mysqli_error($conn);
    }
?>