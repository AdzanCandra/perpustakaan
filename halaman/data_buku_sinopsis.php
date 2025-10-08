<?php
$id_t_buku = $_GET["id_t_buku"];
$sb = ambil_data("SELECT * FROM t_buku WHERE id_t_buku = $id_t_buku")[0];
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-5 p-5">
                <div class="border-bottom h2">Sinopsis Buku</div>
                <div class="d-flex border-bottom p-2">
                    <div class="table-responsive-lg">
                        <img src="<?= "./src/image/buku/" . $sb["gambar"]; ?>" alt="<?= $sb["nama_buku"]; ?>"
                            width="220" height="270"><br><br>
                        <table class="mx-3" cellpadding="4">
                            <tr>
                                <th>Judul</th>
                                <td>
                                    <?= $sb["nama_buku"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Jenis</th>
                                <td>
                                    <?= $sb["jenis"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Penulis</th>
                                <td>
                                    <?= $sb["penulis"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>
                                    <?= $sb["penerbit"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Tahun Terbit</th>
                                <td>
                                    <?= $sb["tahun_terbit"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Stok Buku</th>
                                <td>
                                    <?= $sb["stok"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Sinopsis</th>
                                <td>
                                    <?= $sb["sinopsis"]; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div><br>
                <a href=" index.php?data_buku" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
</main>