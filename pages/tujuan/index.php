<?php 
    $sql_tampil = "SELECT * FROM tujuan;";
    $hasil = mysqli_query($conn, $sql_tampil);
?>

<div class="container d-flex justify-content-center align-items-center flex-column min-vh-100">
    <div class="row shadow border border-black p-3 mb-5">
        <h1 class="judul">Data Tujuan</h1>
        <!-- <a href="tujuan/tambah_form_tujuan.php">Tambah Tujuan</a> -->
         <div class="col mb-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahTujuan">
                    Tambah Tujuan
                </button>
            </div>
        <table id="tableTujuan" class="table table-dark table-hover border border-white">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Tujuan</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($hasil as $tujuan => $data):?>
                    <tr>
                        <td class="table-data"><?= ++$tujuan ?></td>
                        <td class="table-data"><?= htmlspecialchars($data['nama_tujuan']) ?></td>
                        <td class="table-data">
                            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalEditTujuan"
                                    data-id="<?= $data['id_tujuan'] ?>"
                                    data-tujuan="<?= htmlspecialchars($data['nama_tujuan'], ENT_QUOTES) ?>"
                                >Edit</button> | 
                            <a href="index.php?page=tujuan-delete&id_tujuan=<?= $data['id_tujuan'] ?>" 
                            onclick="return confirm('Yakin ingin menghapus tujuan ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
    include "pages/tujuan/edit_form.php";
    include "pages/tujuan/tambah_form.php";
?>