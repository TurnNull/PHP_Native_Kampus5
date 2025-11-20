<?php 
    $id = $_GET['id_komentar'];
    $sql_hapus = "DELETE FROM komentar WHERE id_komentar = $id";
    $hasil = mysqli_query($conn, $sql_hapus);

    if(isset($hasil)) {
        echo "Komentar berhasil dihapus<br>";
        echo "<a href='route.php?page=komentar'>Lihat komentar</a>";
    } else {
        echo "Komentar gagal dihapus: ". mysqli_error($conn);
    }
?>