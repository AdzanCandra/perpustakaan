<?php 
if (isset($_POST["tambah-input-data-anggota"])) {
    require "../function.php";
    $tambah_data_anggota = tambah_data_anggota();
    echo $tambah_data_anggota > 0 
        ? "<script>
            alert('Data berhasil ditambah!');
            location.href = '../index.php?data_anggota';
        </script>"
        : "<script>
            alert('Data gagal ditambah!');
            location.href = '../index.php?data_anggota';
        </script>";
    }
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Input Data Anggota</div>
                <form action="halaman/input_data_anggota.php" method="post" class="py-4 border-bottom" enctype="multipart/form-data">
                <div class="table-responsive-lg">    
                <table cellpadding="5">
                        <tr>
                            <th>Nama Lengkap</th>
                            <td><input type="text" class="form-control" name="nama" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td><input type="date" class="form-control" name="tgl_lahir" autocomplete="off" required></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td><select class="form-select" name="jenis_kelamin" id="jenis-kelamin">
                                <option value="Laki-laki" selected>Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><textarea class="form-control" name="alamat" cols="35" rows="5" required></textarea></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <a href="index.php?data_anggota" class="btn btn-light">Batal</a>
                                <button class="btn btn-primary" name="tambah-input-data-anggota">Tambah</button>
                            </td>
                        </tr>
                    </table>
                </div>
                </form>
            </div>
        </div>
    </div>
</main>