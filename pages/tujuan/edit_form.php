<div class="modal fade" id="modalEditTujuan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalLabelEdit" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalLabelEdit">Edit Komentar</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="index.php?page=tujuan-update" method="POST">
                    <input type="hidden" name="id_tujuan" id="edit_id_tujuan" value="<?= $data['id_tujuan'] ?>">
                <div class="mb-3">
                    <label for="nama_tujuan" class="form-label">Nama Tujuan</label>
                    <input type="text" class="form-control" id="edit_tujuan" name="nama_tujuan" value="<?= $data['nama_tujuan'] ?>" required>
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
    
    <div class="container d-flex justify-content-center align-items-center flex-column min-vh-100">
        <h2>Edit Tujuan</h2>
        <div class="row border border-black shadow p-3 mb-5">
            <form action="update_tujuan.php" method="POST">
                
                <input class="btn btn-secondary mt-3 " type="submit" name="kirim" value="Kirim">
            </form>
        </div>
    </div>