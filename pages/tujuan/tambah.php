<?php 
    $kirim = $_POST['kirim'];
    $nama_tujuan = $_POST['nama_tujuan'];

    $sql_simpan = "INSERT INTO tujuan (nama_tujuan) VALUES ('$nama_tujuan')";

    if($kirim) {
        $hasil = mysqli_query($conn, $sql_simpan);
    }

    if(isset($kirim)) {
        echo "Tujuan berhasil disimpan<br>";
        header("Location: index.php?page=tujuan");
    } else {
        echo "Tujuan gagal disimpan: ". mysqli_error($conn);
    }
?>