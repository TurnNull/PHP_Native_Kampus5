<?php 
    $id = $_GET['id_tujuan'];
    $sql_hapus = "DELETE FROM tujuan WHERE id_tujuan = $id";
    $hasil = mysqli_query($conn, $sql_hapus);

    if(isset($hasil)) {
        echo "Tujuan berhasil dihapus<br>";
        echo "<a href='route.php?page=tujuan'>Lihat tujuan</a>";
    } else {
        echo "Tujuan gagal dihapus: ". mysqli_error($conn);
    }
?>