<?php 
    $conn = mysqli_connect(
        "localhost",
        "root",
        "zerozero",
        "sikc5b_db"
    ); 

    if(!$conn) {
        die("Koneksi gagal: ". mysqli_connect_error());
    }
    // echo "Koneksi berhasil<br>";
?>