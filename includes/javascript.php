<script>
// Populate the edit modal from data- attributes on the clicked Edit button (no AJAX)
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalEditKomentar');
    if (!modalEl) return;
    modalEl.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Button that triggered the modal
        if (!button) return;
        var id = button.getAttribute('data-id') || '';
        var nim = button.getAttribute('data-nim') || '';
        var nama = button.getAttribute('data-nama') || '';
        var tujuan = button.getAttribute('data-tujuan') || '';
        var komentar = button.getAttribute('data-komentar') || '';

        var f_id = document.getElementById('edit_id_komentar');
        var f_nim = document.getElementById('edit_nim');
        var f_nama = document.getElementById('edit_nama');
        var f_tujuan = document.getElementById('edit_tujuan');
        var f_komentar = document.getElementById('edit_komentar');

        if (f_id) f_id.value = id;
        if (f_nim) f_nim.value = nim;
        if (f_nama) f_nama.value = nama;
        if (f_tujuan) f_tujuan.value = tujuan;
        if (f_komentar) f_komentar.value = komentar;
    });
});

document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalEditTujuan');
    if (!modalEl) return;
    modalEl.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Button that triggered the modal
        if (!button) return;
        var id = button.getAttribute('data-id') || '';
        var tujuan = button.getAttribute('data-tujuan') || '';

        var f_id = document.getElementById('edit_id_tujuan');
        var f_tujuan = document.getElementById('edit_tujuan');

        if (f_id) f_id.value = id;
        if (f_tujuan) f_tujuan.value = tujuan;
    });
});
</script>

<script>
$(document).ready(function () {
    $('#tableKomentar'). DataTable({
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
    });
});
</script>

<script>
$(document).ready(function () {
    $('#tableTujuan'). DataTable({
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
    });
});
</script>