<?php
    $sql_tujuan = "SELECT * FROM tujuan";
    $hasil_tujuan = mysqli_query($conn, $sql_tujuan);
?>

    <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalLabel">Tambah Komentar</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="index.php?page=komentar-add" method="POST">
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <label for="tujuan" class="form-label">Tujuan</label>
                    <select name="tujuan" class="form-select mb-3">
                        <option value="" disabled selected>Pilih Tujuan</option>
                        <?php foreach($hasil_tujuan as $hasil): ?>
                            <option value="<?= $hasil['id_tujuan'] ?>"><?= $hasil['nama_tujuan'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Tinggalkan komentar disini" id="komentar" name="komentar" style="max-height: 200px; width: 400px;"></textarea>
                        <label for="komentar">Komentar</label>
                    </div>
            </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input class="btn btn-primary" type="submit" name="kirim" value="Kirim">
                </div>
                </form>
            </div>
        </div>
    </div>