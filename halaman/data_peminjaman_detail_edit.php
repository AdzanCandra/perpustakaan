<?php
if (isset($_POST["simpan-data-peminjaman-detail-edit"])) {
    $edit_data_peminjaman_detail = edit_data_peminjaman_detail();
    $id = $edit_data_peminjaman_detail[1];
    if ($edit_data_peminjaman_detail[0] > 0) {
        echo "<script>
            alert('Data peminjaman berhasil diubah!');
            location.href = 'index.php?data_peminjaman_edit&id_t_peminjaman=$id';
        </script>";
    } else if ($edit_data_peminjaman_detail[0] == 0) {
        echo "<script>
            alert('Tidak ada data yang diubah!');
            location.href = 'index.php?data_peminjaman_edit&id_t_peminjaman=$id';
        </script>";
    } else {
        echo "<script>
            alert('Data peminjaman gagal diubah!');
            location.href = 'index.php?data_peminjaman_edit&id_t_peminjaman=$id';
        </script>";
    }
}

$id_t_detil_pinjam = $_GET["id_t_detil_pinjam"];

$dpde = ambil_data("SELECT * FROM t_detil_pinjam AS tdp
JOIN t_buku AS tb ON (tb.id_t_buku = tdp.id_t_buku)
WHERE tdp.id_t_detil_pinjam = $id_t_detil_pinjam")[0];
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Edit Detail Pinjam</div><br>
                <form action="index.php?data_peminjaman_detail_edit" method="post">
                <input type="hidden" name="id_t_detil_pinjam" value="<?= $dpde["id_t_detil_pinjam"]; ?>">
                <div class="table-responsive-lg">
                <table cellpadding="5">
                    <input type="hidden" name="qty_sebelum" value="<?= $dpde["qty"]; ?>">
                    <tr>
                        <th>Nama Buku</th>
                        <td><?= $dpde["nama_buku"]; ?></td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td><?= $dpde["penulis"]; ?></td>
                    </tr>
                    <tr>
                        <th>Qty</th>
                        <td><input type="number" class="form-control" name="qty" value="<?= $dpde["qty"]; ?>"></td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
                        <td><select name="kondisi" class="form-select">
                            <option value="Rusak" <?= $dpde["kondisi"] == "Rusak" ? "selected" : ""; ?>>Rusak</option>
                            <option value="Bagus" <?= $dpde["kondisi"] == "Bagus" ? "selected" : ""; ?>>Bagus</option>
                            <option value="Hilang" <?= $dpde["kondisi"] == "Hilang" ? "selected" : ""; ?>>Hilang</option>
                        </select></td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td><textarea name="keterangan" class="form-control"><?= $dpde["keterangan"]; ?></textarea></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <a href="index.php?data_peminjaman_edit&id_t_peminjaman=<?= $dpde["id_t_peminjaman"]; ?>" class="btn btn-light">Kembali</a>
                            <button class="btn btn-primary" name="simpan-data-peminjaman-detail-edit">Simpan</button>
                        </td>
                    </tr>
                </table>
                </div>
                </form>
            </div>
        </div>
    </div>
</main>