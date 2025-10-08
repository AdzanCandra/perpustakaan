<?php
$id_t_peminjaman = $_GET["id_t_peminjaman"];
$dp = ambil_data("SELECT tp.no_peminjaman, tp.tgl_pinjam, tdp.tgl_kembali, ta.no_anggota, ta.nama AS ta_nama FROM t_peminjaman AS tp 
JOIN t_anggota AS ta ON (ta.id_t_anggota = tp.id_t_anggota)
JOIN t_detil_pinjam AS tdp ON (tdp.id_t_peminjaman = tp.id_t_peminjaman)
WHERE tp.id_t_peminjaman = $id_t_peminjaman")[0];
$dp_jumlah = ambil_data("SELECT SUM(tdp.qty) AS jumlah_buku FROM t_detil_pinjam AS tdp 
    JOIN t_peminjaman AS tp ON (tp.id_t_peminjaman = tdp.id_t_peminjaman)
    WHERE tp.id_t_peminjaman = $id_t_peminjaman
    GROUP BY tp.no_peminjaman
")[0];
# Pinjam Buku
$detail_pinjam_buku = ambil_data("SELECT tb.nama_buku, tb.penulis, tb.harga, tp.tgl_kembali, tdp.qty FROM t_peminjaman AS tp
JOIN t_detil_pinjam AS tdp ON (tdp.id_t_peminjaman = tp.id_t_peminjaman)
JOIN t_buku AS tb ON (tb.id_t_buku = tdp.id_t_buku)
WHERE tp.id_t_peminjaman = $id_t_peminjaman");
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Detail Peminjaman</div>
                <div class="table-responsive-lg">
                    <table cellpadding="5" class="d-block py-2">
                        <tr>
                            <th>No Peminjaman</th>
                            <td>
                                <?= $dp["no_peminjaman"]; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Pinjam</th>
                            <td>
                                <?= $dp["tgl_pinjam"]; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Batas Pengembalian</th>
                            <td id="batas-pengembalian">
                                <?= $dp["tgl_kembali"]; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>No Anggota</th>
                            <td>
                                <?= $dp["no_anggota"]; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Nama Anggota</th>
                            <td>
                                <?= $dp["ta_nama"]; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah Buku</th>
                            <td>
                                <?= $dp_jumlah["jumlah_buku"]; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <br>
                <div class="table-responsive-lg">
                    <table cellpadding="3" class="table table-striped table-bordered">
                        <tr>
                            <th>No</th>
                            <th>Nama Buku</th>
                            <th>Penulis</th>
                            <th>Batas Pengembalian</th>
                            <th>Qty</th>
                        </tr>
                        <?php
                        $i = 1;
                        foreach ($detail_pinjam_buku as $dpb) {
                            ?>
                            <tr>
                                <td>
                                    <?= $i; ?>
                                </td>
                                <td>
                                    <?= $dpb["nama_buku"]; ?>
                                </td>
                                <td>
                                    <?= $dpb["penulis"]; ?>
                                </td>
                                <td>
                                    <?= $dpb["tgl_kembali"]; ?>
                                </td>
                                <td>
                                    <?= $dpb["qty"]; ?>
                                </td>
                            </tr>
                            <?php $i++;
                        } ?>
                    </table>
                </div>
                <a href="index.php?data_peminjaman" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</main>
<script src="./src/js/data_peminjaman_admin.js"></script>