<?php 
    $kirim = $_POST['kirim'];
    $nim = $_POST['nim'];
    $id_tujuan = $_POST['tujuan'];
    $nama = $_POST['nama'];
    $komentar = $_POST['komentar'];

    $sql_simpan = "INSERT INTO komentar (nim, nama, id_tujuan, komentar) 
    VALUES ('$nim', '$nama', '$id_tujuan', '$komentar')";

    if($kirim) {
        $hasil = mysqli_query($conn, $sql_simpan);
    }

    if(isset($kirim)) {
        echo "Komentar berhasil disimpan<br>";
        // echo "<a href='../tampil_komentar.php'>Lihat komentar</a>";
        header("Location: index.php?page=komentar");
        exit();
    } else {
        echo "Komentar gagal disimpan: ". mysqli_error($conn);
    }
?>