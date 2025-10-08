<?php 
if (isset($_POST["tambah-input-data-buku"])) {
    require "../function.php";
    $tambah_data_buku = tambah_data_buku();
    echo $tambah_data_buku > 0 
        ? "<script>
            alert('Data berhasil ditambah!');
            location.href = '../index.php?data_buku';
        </script>"
        : "<script>
            alert('Data gagal ditambah!');
            location.href = '../index.php?data_buku';
        </script>";
    }
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Input Data Buku</div>
                <form action="halaman/input_data_buku.php" method="post" class="py-4 border-bottom" enctype="multipart/form-data">
                <div class="table-responsive-lg">    
                <table cellpadding="5">
                        <tr>
                            <th>Nama Buku</th>
                            <td><input type="text" class="form-control" name="nama_buku" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Penulis</th>
                            <td><input type="text" class="form-control" name="penulis" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Jenis Buku</th>
                            <td><select class="form-select" name="jenis" id="jenis-buku">
                                <option value="Komputer">Komputer</option>
                                <option value="Agama">Agama</option>
                                <option value=" Pengetahuan Umum">Pengetahuan Umum</option>
                                <option value="Fiksi">Fiksi</option>
                                <option value="Novel">Novel</option>
                                <option value="Pengembangan Diri">Pengembangan Diri</option>
                                <option value="Komik">Komik</option>
                            </select></td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td><input type="text" class="form-control" name="penerbit" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td><input type="number" min="0" class="form-control" name="tahun_terbit" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Kode Rak</th>
                            <td><input type="text" class="form-control" name="kode_rak" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td><input type="number" min="0" class="form-control" name="stok" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Sinopsis</th>
                            <td><textarea class="form-control" name="sinopsis" required></textarea></td>
                        </tr>
                        <tr>
                            <th>Cover Buku</th>
                            <td><input type="file" class="form-control" name="gambar" accept="image/*"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <a href="index.php?data_buku" class="btn btn-light">Batal</a>
                                <button class="btn btn-primary" name="tambah-input-data-buku">Tambah</button>
                            </td>
                        </tr>
                    </table>
                </div>
                </form>
            </div>
        </div>
    </div>
</main>