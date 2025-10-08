<?php
if (isset($_POST["simpan-data-buku-edit"])) {
    require "../function.php";
    $edit = edit_data_buku();
    if ($edit > 0) {
        echo "<script>
                alert('Data buku berhasil diubah!');
                location.href = '../index.php?data_buku';
            </script>";
    } else if ($edit == 0) {
        echo "<script>
                alert('Data tidak ada yang diubah!');
                location.href = '../index.php?data_buku';
            </script>";
    } else {
        echo "<script>
                alert('Data buku gagal diubah!');
                location.href = '../index.php?data_buku';
            </script>";
    }
}

$id_t_buku = $_GET["id_t_buku"]; 
$dbe = ambil_data("SELECT * FROM t_buku WHERE id_t_buku = $id_t_buku")[0];
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Edit Data Buku</div>
                <form action="halaman/data_buku_edit.php" method="post" class="py-4 border-bottom" enctype="multipart/form-data">
                    <input type="hidden" name="gambar-lama" value="<?= $dbe["gambar"]; ?>">
                    <input type="hidden" value="<?= $_GET["id_t_buku"]; ?>" name="id_t_buku">
                    <div class="table-responsive-lg">
                    <table cellpadding="3">
                        <tr>
                            <th>Nama Buku</th>
                            <td><input type="text" class="form-control" value="<?= $dbe["nama_buku"]; ?>" name="nama_buku"></td>
                        </tr>
                        <tr>
                            <th>Penulis</th>
                            <td><input type="text" class="form-control" value="<?= $dbe["penulis"]; ?>" name="penulis"></td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td><input type="text" class="form-control" value="<?= $dbe["penerbit"]; ?>" name="penerbit"></td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td><input type="number" class="form-control" value="<?= $dbe["tahun_terbit"]; ?>" name="tahun_terbit"></td>
                        </tr>
                        <tr>
                            <th><label for="jenis-buku">Jenis Buku</label></th>
                            <td><select class="form-select" name="jenis" id="jenis-buku">
                                <option value="Komputer" <?= $dbe["jenis"] == "Komputer" ?"selected" :""; ?>>Komputer</option>
                                <option value="Agama" <?= $dbe["jenis"] == "Agama" ?"selected" :""; ?>>Agama</option>
                                <option value="Pengetahuan Umum" <?= $dbe["jenis"] == "Pengetahuan Umum" ?"selected" :""; ?>>Pengetahuan Umum</option>
                                <option value="Fiksi" <?= $dbe["jenis"] == "Fiksi" ?"selected" :""; ?>>Fiksi</option>
                                <option value="Novel" <?= $dbe["jenis"] == "Novel" ?"selected" :""; ?>>Novel</option>
                                <option value="Pengembangan Diri" <?= $dbe["jenis"] == "Pengembangan Diri" ?"selected" :""; ?>>Pengembangan Diri</option>
                                <option value="Komik" <?= $dbe["jenis"] == "Komik" ?"selected" :""; ?>>Komik</option>
                            </select></td>
                        </tr>
                        <tr>
                            <th>Kode Rak</th>
                            <td><input type="text" class="form-control" value="<?= $dbe["kode_rak"]; ?>" name="kode_rak"></td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td><input type="number" min="0" class="form-control" value="<?= $dbe["stok"]; ?>" name="stok"></td>
                        </tr>
                        <tr>
                            <th>Sinopsis</th>
                            <td><textarea class="form-control" name="sinopsis"><?php $sinopsis = $dbe["sinopsis"];
                                    if (str_contains($sinopsis, "&nbsp;")) {
                                        $text = explode("&nbsp;", $sinopsis);
                                        $sinopsis = implode(" ", $text); 
                                    }
                                    if (str_contains($sinopsis, "<br>")) {
                                        $text = explode("<br>", $sinopsis);
                                        $sinopsis = implode("\n", $text); 
                                    }   
                                    echo $sinopsis;
                                ?></textarea></td>
                        </tr>
                        <tr>
                            <th>Cover Buku</th>
                            <td><input type="file" class="form-control" name="gambar" accept="image/*"></td>
                            <td><img src="<?= "./src/image/buku/".$dbe["gambar"]; ?>" width="80" height="100"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <a href="index.php?data_buku" class="btn btn-light">Batal</a>
                                <button class="btn btn-primary" name="simpan-data-buku-edit">Simpan</button>
                            </td>
                        </tr>
                    </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>