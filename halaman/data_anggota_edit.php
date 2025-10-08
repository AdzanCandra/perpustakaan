<?php
if (isset($_POST["simpan-data-anggota-edit"])) {
    require "../function.php";
    $edit = edit_data_anggota();
    if ($edit > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                location.href = '../index.php?data_anggota';
            </script>";
    } else if ($edit == 0) {
        echo "<script>
                alert('Data tidak ada yang diubah!');
                location.href = '../index.php?data_anggota';
            </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah!');
                location.href = '../index.php?data_anggota';
            </script>";
    }
}

$id_t_anggota = $_GET["id_t_anggota"];
$dba = ambil_data("SELECT * FROM t_anggota WHERE id_t_anggota = $id_t_anggota")[0];
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Edit Data Anggota</div>
                <form action="halaman/data_anggota_edit.php" method="post" class="py-4 border-bottom">
                    <input type="hidden" value="<?= $_GET["id_t_anggota"]; ?>" name="id_t_anggota">
                    <div class="table-responsive-lg">
                        <table cellpadding="3">
                            <tr>
                                <th>No Anggota</th>
                                <td>
                                    <?= $dba["no_anggota"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Nama Anggota</th>
                                <td><input type="text" class="form-control" value="<?= $dba["nama"]; ?>" name="nama"
                                        autocomplete="off"></td>
                            </tr>
                            <tr>
                                <th>Tanggal Daftar</th>
                                <td>
                                    <?= $dba["tgl_daftar"]; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td><input type="date" class="form-control" value="<?= $dba["tgl_lahir"]; ?>"
                                        name="tgl_lahir"></td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td><label for="jenis-kelamin-perempuan"><input type="radio"
                                            id="jenis-kelamin-perempuan" name="jenis_kelamin" value="Perempuan"
                                            <?= $dba["jenis_kelamin"] == "Perempuan" ? "checked" : "" ?>>Perempuan</label><label for="jenis-kelamin-laki"><input type="radio"
                                            id="jenis-kelamin-laki" name="jenis_kelamin" value="Laki-laki"
                                            <?= $dba["jenis_kelamin"] == "Laki-laki" ? "checked" : "" ?>>Laki-laki</label>
                                </td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td><textarea cols="30" rows="7" class="form-control"
                                        name="alamat"><?= $dba["alamat"]; ?></textarea></td>
                            </tr>
                            <tr>
                                <th><label for="status">Status</label></th>
                                <td><select class="form-select" name="status" id="status">
                                        <option value="Aktif" <?= $dba["status"] == "Aktif" ? "selected" : ""; ?>>Aktif
                                        </option>
                                        <option value="Tidak Aktif" <?= $dba["status"] == "Tidak Aktif" ? "selected" : ""; ?>>Tidak Aktif</option>
                                    </select></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    <a href="index.php?data_anggota" class="btn btn-light">Batal</a>
                                    <button class="btn btn-primary" name="simpan-data-anggota-edit">Simpan</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>