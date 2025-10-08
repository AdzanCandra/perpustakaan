<?php
if (!isset($_SESSION["akun"])) {
    header("Location: index.php?data_buku");
    exit;
}
$jumlah_peminjaman_admin = ambil_data("SELECT * FROM t_peminjaman");
$jumlah_anggota = ambil_data("SELECT * FROM t_anggota");
$jumlah_buku = ambil_data("SELECT SUM(stok) AS stok FROM t_buku")[0]["stok"];
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Dashboard</div><br>
                <div class="d-flex flex-wrap">
                    <div class="card text-white mb-3 w-75" style="max-width: 15rem; margin-right: 20px;">
                        <div class="card-header bg-success h2">
                            <?php
                                if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") {
                                    echo count($jumlah_peminjaman_admin);
                                }
                            ?><br>
                            <span class="h6">Jumlah Peminjaman</span>
                        </div>
                        <div class="card-body border border-success bg-light">
                            <a href="index.php?data_peminjaman">
                                <p class="card-text text-success"><u>Lihat Detail</u></p>
                            </a>
                        </div>
                    </div>
                    <div class="card text-white mb-3 w-75" style="max-width: 15rem; margin-right: 20px;">
                        <div class="card-header bg-warning h2"><?= $jumlah_buku; ?><br>
                            <span class="h6">Stok Buku Yang Tersedia</span>
                        </div>
                        <div class="card-body border border-warning bg-light">
                            <a href="index.php?data_buku">
                                <p class="card-text text-warning"><u>Lihat Detail</u></p>
                            </a>
                        </div>
                    </div>
                    <?php
                        if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") { ?>
                    <div class="card text-white mb-3 w-75" style="max-width: 15rem; margin-right: 20px;">
                        <div class="card-header bg-primary h2"><?= count($jumlah_anggota); ?><br>
                            <span class="h6">Jumlah Anggota</span>
                        </div>
                        <div class="card-body border border-primary bg-light">
                            <a href="index.php?data_anggota">
                                <p class="card-text text-primary"><u>Lihat Detail</u></p>
                            </a>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>