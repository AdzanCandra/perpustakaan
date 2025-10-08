<?php

if (isset($_POST["simpan-data-peminjaman-edit"])) {
    $edit_data_peminjaman = edit_data_peminjaman();
    if ($edit_data_peminjaman[0] > 0) {
        echo "<script>
                alert('Data peminjaman berhasil diubah!');
                location.href = 'index.php?data_peminjaman';
            </script>";
    } else if ($edit_data_peminjaman[0] == 0) {
        echo "<script>
                alert('Data tidak ada yang diubah!');
                location.href = 'index.php?data_peminjaman';
            </script>";
    } else if ($edit_data_peminjaman[0] == -1) {
        $id = $edit_data_peminjaman[1];
        echo "<script>
                alert('Data peminjaman gagal diubah, Nomor Anggota Tidak ada Di Daftar Anggota!');
                location.href = 'index.php?data_peminjaman_edit&id_t_peminjaman=$id';
            </script>";
    }
}

$id_t_peminjaman = $_GET["id_t_peminjaman"];

$dpe = ambil_data("SELECT tp.no_peminjaman, tp.tgl_pinjam, ta.no_anggota, ta.nama AS ta_nama, tp.tgl_kembali FROM t_peminjaman AS tp
JOIN t_anggota AS ta ON (ta.id_t_anggota = tp.id_t_anggota)
WHERE tp.id_t_peminjaman = $id_t_peminjaman")[0];

$detail_pinjam_edit2 = ambil_data("SELECT * FROM t_detil_pinjam AS tdp
JOIN t_peminjaman AS tp ON (tp.id_t_peminjaman = tdp.id_t_peminjaman)
JOIN t_buku AS tb ON (tb.id_t_buku = tdp.id_t_buku)
WHERE tp.id_t_peminjaman = $id_t_peminjaman
");

$data_anggota = ambil_data("SELECT * FROM t_anggota");
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Edit Peminjaman</div>
                <form action="index.php?data_peminjaman_edit" method="post" class="py-4">
                    <input type="hidden" value="<?= $_GET["id_t_peminjaman"]; ?>" name="id_t_peminjaman">
                    <div class="table-responsive-lg">
                    <table cellpadding="5">
                        <tr>
                            <th>No Peminjaman</th>
                            <td><?= $dpe["no_peminjaman"]; ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal Pinjam</th>
                            <td><?= $dpe["tgl_pinjam"]; ?></td>
                        </tr>
                        <tr>
                            <th>No Anggota</th>
                            <td><input type="text" class="form-control" value="<?= $dpe["no_anggota"]; ?>" name="no_anggota" list="no-anggota">
                            <datalist id="no-anggota">
                            <?php foreach ($data_anggota as $da) { ?>
                                <option value="<?= $da["no_anggota"]; ?>"><?= $da["nama"]; ?></option>
                            <?php } ?>
                            </datalist>
                            </td>
                        </tr>
                        <tr>
                            <th>Nama Anggota</th>
                            <td><?= $dpe["ta_nama"] ?></td>
                        </tr>
                        <tr>
                            <th>Batas Pengembalian</th>
                            <td><?= $dpe["tgl_kembali"]; ?></td>
                        </tr>
                    </table></div><br>
                    <div class="table-responsive-lg">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>No</th>
                        <th>Nama Buku</th>
                        <th>Penulis</th>
                        <th>Qty</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Keterangan</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $i = 1;
                    foreach ($detail_pinjam_edit2 as $dpe2) { ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= $dpe2["nama_buku"]; ?></td>
                            <td><?= $dpe2["penulis"]; ?></td>
                            <td><?= $dpe2["qty"]; ?></td>
                            <td><?= $dpe2["kondisi"]; ?></td>
                            <td><?= $dpe2["denda"]; ?></td>
                            <td><?= $dpe2["keterangan"]; ?></td>
                            <td>
                                <div class="d-flex">
                                    <a href="index.php?data_peminjaman_detail_edit&id_t_detil_pinjam=<?= $dpe2["id_t_detil_pinjam"]; ?>" class="btn btn-primary mx-1">Edit</a>
                                    <a onclick="return confirm('Ingin Menghapus Data Detail Pinjam?')" href="index.php?data_peminjaman_detail_hapus&id_t_peminjaman=<?= $dpe2["id_t_peminjaman"]; ?>&id_t_detil_pinjam=<?= $dpe2["id_t_detil_pinjam"]; ?>" class="btn btn-danger mx-1">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php $i++; } ?>
                </table></div><br>
                <a href="index.php?data_peminjaman" class="btn btn-light">Kembali</a>
                <button class="btn btn-primary" name="simpan-data-peminjaman-edit">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</main>