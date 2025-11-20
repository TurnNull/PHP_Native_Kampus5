
<div class="modal fade" id="modalTambahTujuan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="modalLabel">Tambah Komentar</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form action="route.php?page=tujuan-add" method="POST">
                <div class="mb-3">
                <label for="nama_tujuan" class="form-label">Nama Tujuan</label>
                <input type="text" class="form-control" id="nama_tujuan" name="nama_tujuan" required>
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