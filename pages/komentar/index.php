<?php 
    $sql_tampil = "SELECT kmt.id_komentar, kmt.id_tujuan, kmt.nim, kmt.nama, tjn.nama_tujuan, kmt.komentar 
    FROM komentar AS kmt
    JOIN tujuan AS tjn
    ON kmt.id_tujuan = tjn.id_tujuan
    ORDER BY kmt.tgl_update DESC;";
    $hasil = mysqli_query($conn, $sql_tampil);
?>

    <div class="container d-flex justify-content-center align-items-center flex-column min-vh-100">
        <div class="row shadow border border-black p-3 mb-5">
            <h1 class="judul">Data Komentar</h1>
            <!-- <a href="komentar/tambah_form_komentar.php">Tambah Komentar></a> -->
            <div class="col mb-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    Tambah Komentar
                </button>
            </div>
            <table id="tableKomentar" class="table table-dark table-hover border border-white">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Tujuan Komentar</th>
                        <th>Komentar</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($hasil as $komentar => $data): ?>
                        <tr>
                            <td class="table-data"><?= ++$komentar ?></td>
                            <td class="table-data"><?= htmlspecialchars($data['nim']) ?></td>
                            <td class="table-data"><?= htmlspecialchars($data['nama']) ?></td>
                            <td class="table-data"><?= htmlspecialchars($data['nama_tujuan']) ?></td>
                            <td class="table-data"><?= $data['komentar'] ?></td>
                            <td class="table-data">
                                <?php if (is_logged_in() && current_role() === 'admin'): ?>
                                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalEditKomentar"
                                        data-id="<?= $data['id_komentar'] ?>"
                                        data-nim="<?= htmlspecialchars($data['nim'], ENT_QUOTES) ?>"
                                        data-nama="<?= htmlspecialchars($data['nama'], ENT_QUOTES) ?>"
                                        data-tujuan="<?= $data['id_tujuan'] ?>"
                                        data-komentar="<?= htmlspecialchars($data['komentar'], ENT_QUOTES) ?>"
                                    >Edit</button> | 
                                    <a href="index.php?page=komentar-delete&id_komentar=<?= $data['id_komentar'] ?>" onclick="return confirm('Yakin ingin menghapus komentar ini?')">Hapus</a>
                                <?php elseif (is_logged_in() && current_role() === 'pegawai'): ?>
                                    <?php $sessionUser = $_SESSION['user']['username'] ?? ''; ?>
                                    <?php if ($sessionUser === $data['nim']): ?>
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalEditKomentar"
                                            data-id="<?= $data['id_komentar'] ?>"
                                            data-nim="<?= htmlspecialchars($data['nim'], ENT_QUOTES) ?>"
                                            data-nama="<?= htmlspecialchars($data['nama'], ENT_QUOTES) ?>"
                                            data-tujuan="<?= $data['id_tujuan'] ?>"
                                            data-komentar="<?= htmlspecialchars($data['komentar'], ENT_QUOTES) ?>"
                                        >Edit</button>
                                    <?php else: ?>
                                        <span>-</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php 
    include "pages/komentar/edit_form.php";
    include "pages/komentar/tambah_form.php";
?>