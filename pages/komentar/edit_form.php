<?php
$sql_tujuan = "SELECT * FROM tujuan";
$hasil_tujuan = mysqli_query($conn, $sql_tujuan);
?>
    <div class="modal fade" id="modalEditKomentar" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalLabelEdit" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalLabelEdit">Edit Komentar</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="route.php?page=komentar-update" method="POST">
                    <input type="hidden" name="id_komentar" id="edit_id_komentar" value="">
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="edit_nim" name="nim" value="" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" value="" required>
                    </div>
                    <label for="tujuan" class="form-label">Tujuan</label>
                    <select name="tujuan" id="edit_tujuan" class="form-select mb-3">
                        <option value="" disabled selected>Pilih Tujuan</option>
                        <?php foreach($hasil_tujuan as $hasil): ?>
                            <option value="<?= $hasil['id_tujuan'] ?>"><?= $hasil['nama_tujuan'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Tinggalkan komentar disini" id="edit_komentar" name="komentar" style="max-height: 200px; max-width:465px"></textarea>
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
<!-- footer is included by the parent page -->