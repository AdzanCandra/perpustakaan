<?php
date_default_timezone_set("Asia/Jakarta");
$koneksi = mysqli_connect("localhost", "root", "", "perpus2");

function login()
{
    global $koneksi;

    $username = htmlspecialchars($_POST["username"]);
    $password = htmlspecialchars($_POST["password"]);

    $cek_akun = ambil_data("SELECT * FROM t_account AS tac  
    JOIN p_role AS pr ON (pr.id_p_role = tac.id_p_role)
    WHERE username = '$username'");

    if ($cek_akun != null) {

        if (!password_verify($password, $cek_akun[0]["password"]))
            return -1;

        if ($cek_akun[0]["username"] == "adm" && password_verify($password, $cek_akun[0]["password"])) {
            $_SESSION["akun"] = [
                "username" => $username,
                "nama_role" => $cek_akun[0]["nama_role"],
                "id_t_account" => $cek_akun[0]["id_t_account"]
            ];

            header("Location: index.php");
            exit;
        } else {
            $id_t_account = $cek_akun[0]["id_t_account"];
            $acc = ambil_data("SELECT * FROM t_account AS tac
            JOIN t_anggota AS ta ON (ta.id_t_account = tac.id_t_account)
            WHERE tac.id_t_account = $id_t_account");

            if ($acc[0]["acc"] == "false")
                return -1;

            $_SESSION["akun"] = [
                "username" => $username,
                "nama_role" => $cek_akun[0]["nama_role"],
                "id_t_account" => $cek_akun[0]["id_t_account"]
            ];
        }

        header("Location: index.php?data_buku");
        exit;
    }

    return -1;
}

function ganti_password()
{
    global $koneksi;

    $password_lama = htmlspecialchars($_POST["password_lama"]);
    $password_baru = htmlspecialchars($_POST["password_baru"]);
    $konfirmasi_password = htmlspecialchars($_POST["konfirmasi_password"]);
    $update_date = date("Y-m-d H:i:s");

    $id_t_account = $_POST["id_t_account"];
    $akun = ambil_data("SELECT * FROM t_account WHERE id_t_account = $id_t_account");

    if (!password_verify($password_lama, $akun[0]["password"]))
        return -1;
    else if ($password_baru != $konfirmasi_password)
        return -2;

    $encrypt_password = password_hash($password_baru, PASSWORD_DEFAULT);

    mysqli_query($koneksi, "UPDATE t_account
    SET `password` = '$encrypt_password',
        update_date = '$update_date'
    WHERE id_t_account = $id_t_account");

    return mysqli_affected_rows($koneksi);
}

function ambil_data($query)
{
    global $koneksi;

    $db = [];
    $sql_query = mysqli_query($koneksi, $query);
    while ($q = mysqli_fetch_assoc($sql_query)) {
        array_push($db, $q);
    }
    return $db;
}

# PEMINJAMAN

function tambah_data_peminjaman()
{
    global $koneksi;

    $no_peminjaman1 = ambil_data("SELECT no_peminjaman FROM t_peminjaman");
    if (count($no_peminjaman1) > 0)
        $no_peminjaman2 = $no_peminjaman1[count($no_peminjaman1) - 1]["no_peminjaman"];
    else
        $no_peminjaman2 = "PJ-1000000";

    $no_peminjaman = substr($no_peminjaman2, 3) + 1;
    $tgl_pinjam = date("Y-m-d H:i:s");
    $no_anggota = strtoupper(htmlspecialchars($_POST["no_anggota"]));
    $tgl_kembali = date("Y-m-d H:i:s", strtotime(date("Y-m-d 08:00:00") . "14 day"));
    $username = "adm";

    $anggota = ambil_data("SELECT * FROM t_anggota WHERE no_anggota = '$no_anggota'");

    if ($anggota == null)
        return -1;
    if ($anggota != null)
        $id_anggota = $anggota[0]["id_t_anggota"];

    $list_pinjam_buku = [];
    $data_buku2 = ambil_data("SELECT * FROM t_buku");
    foreach ($data_buku2 as $db2) {
        $id = $db2["id_t_buku"];
        if ((int) $_POST["qty$id"] != 0) {
            array_push($list_pinjam_buku, [
                "id_t_buku" => $id,
                "qty" => $_POST["qty$id"]
            ]);
        }
    }

    if ($list_pinjam_buku == null)
        return -2;

    mysqli_query($koneksi, "INSERT INTO t_peminjaman VALUES (
        '', 'PJ-$no_peminjaman', $id_anggota, '$tgl_pinjam', '$tgl_kembali', NULL, '$tgl_pinjam', '$username', '$tgl_pinjam', '$username' 
    )");

    foreach ($list_pinjam_buku as $lpb) {
        $id_buku = $lpb["id_t_buku"];
        $qty = $lpb["qty"];
        $id_t_peminjaman = ambil_data("SELECT MAX(id_t_peminjaman) AS id_t_peminjaman FROM t_peminjaman")[0]["id_t_peminjaman"];
        mysqli_query($koneksi, "INSERT INTO t_detil_pinjam VALUES (
            '', $id_t_peminjaman, $id_buku, '$tgl_kembali', 'Bagus', 0, $qty, NULL, '$tgl_pinjam', '$username'  
        )");

        mysqli_query($koneksi, "UPDATE t_buku
        SET stok = stok - $qty
        WHERE id_t_buku = $id_buku");
    }

    return mysqli_affected_rows($koneksi);
}

function edit_data_peminjaman()
{
    global $koneksi;

    $id_t_peminjaman = $_POST["id_t_peminjaman"];

    $tgl_pinjam = htmlspecialchars($_POST["tgl_pinjam"]);
    $no_anggota = htmlspecialchars($_POST["no_anggota"]);

    $anggota = ambil_data("SELECT * FROM t_anggota WHERE no_anggota = '$no_anggota'");

    if ($anggota == null)
        return [-1, $id_t_peminjaman];
    if ($anggota != null)
        $id_anggota = $anggota[0]["id_t_anggota"];

    mysqli_query($koneksi, "UPDATE t_peminjaman
    SET tgl_pinjam = '$tgl_pinjam',
        id_t_anggota = '$id_anggota'
    WHERE id_t_peminjaman = $id_t_peminjaman
    ");

    return [mysqli_affected_rows($koneksi), $id_t_peminjaman];
}

function hapus_data_peminjaman($id_t_peminjaman)
{
    global $koneksi;

    $t_detil_peminjaman = ambil_data("SELECT * FROM t_detil_pinjam WHERE id_t_peminjaman = $id_t_peminjaman");

    $id_tp = ambil_data("SELECT * FROM t_peminjaman WHERE id_t_peminjaman = $id_t_peminjaman")[0];

    $data_denda = ambil_data("SELECT * FROM `notification` WHERE id_notif = 1")[0]["keterangan"];

    foreach ($t_detil_peminjaman as $tdp) {
        $qty = $tdp["qty"];
        $id_t_buku = $tdp["id_t_buku"];
        mysqli_query($koneksi, "UPDATE t_buku
        SET stok = stok + $qty
        WHERE id_t_buku = $id_t_buku");

        $id = $tdp["id_t_detil_pinjam"];
        $id_tdp = ambil_data("SELECT * FROM t_detil_pinjam WHERE id_t_detil_pinjam = $id")[0];

        $tdp_id_t_peminjaman = $id_tdp["id_t_peminjaman"];
        $tdp_id_t_detil_pinjam = $id_tdp["id_t_detil_pinjam"];
        $tdp_id_t_buku = $id_tdp["id_t_buku"];
        $tdp_tgl_kembali = date("Y-m-d H:i:s");
        $tdp_kondisi = $id_tdp["kondisi"];
        $tdp_denda = (float) $id_tdp["denda"];
        $tdp_qty = $id_tdp["qty"];
        $tdp_keterangan = $id_tdp["keterangan"];
        $tdp_update = $id_tdp["update_date"];
        $tdp_update_by = $_SESSION["akun"]["username"];

        mysqli_query($koneksi, "INSERT INTO t_detil_pinjam_history VALUES (
            $tdp_id_t_detil_pinjam, $tdp_id_t_peminjaman, $tdp_id_t_buku, '$tdp_tgl_kembali', '$tdp_kondisi', $tdp_denda, $tdp_qty, '$tdp_keterangan', '$tdp_update', '$tdp_update_by' 
        )");

        if ($data_denda > 0) {
            mysqli_query($koneksi, "UPDATE `notification`
        SET keterangan = keterangan - 1
        WHERE id_notif = 1");
        }
    }

    $tp_no_peminjaman = $id_tp["no_peminjaman"];
    $tp_id_t_anggota = $id_tp["id_t_anggota"];
    $tp_tgl_pinjam = $id_tp["tgl_pinjam"];
    $tp_tgl_kembali = $id_tp["tgl_kembali"];
    $tp_total_denda = (float) $id_tp["total_denda"];
    $tp_create_date = $id_tp["create_date"];
    $tp_create_by = $id_tp["create_by"];
    $tp_update_by = $id_tp["update_by"];
    $tp_update_date = date("Y-m-d");

    mysqli_query($koneksi, "INSERT INTO t_peminjaman_history VALUES (
        $id_t_peminjaman, '$tp_no_peminjaman', $tp_id_t_anggota, '$tp_tgl_pinjam', '$tp_tgl_kembali', $tp_total_denda, '$tp_create_date', '$tp_create_by', '$tp_update_by', '$tp_update_date'
    )");

    mysqli_query($koneksi, "DELETE FROM t_detil_pinjam WHERE id_t_peminjaman = $id_t_peminjaman");
    mysqli_query($koneksi, "DELETE FROM t_peminjaman WHERE id_t_peminjaman = $id_t_peminjaman");

    return mysqli_affected_rows($koneksi);
}

function edit_data_peminjaman_detail()
{
    global $koneksi;

    $id_t_detil_pinjam = $_POST["id_t_detil_pinjam"];

    $kondisi = htmlspecialchars($_POST["kondisi"]);
    $keterangan = htmlspecialchars($_POST["keterangan"]);
    $qty_sebelum = htmlspecialchars($_POST["qty_sebelum"]);
    $qty = htmlspecialchars($_POST["qty"]);
    $denda = (float) 0;

    $data_denda = ambil_data("SELECT * FROM t_detil_pinjam AS tdp
    JOIN t_buku AS tb ON (tb.id_t_buku = tdp.id_t_buku)
    WHERE tdp.id_t_detil_pinjam = $id_t_detil_pinjam")[0];

    if ($kondisi == "Rusak" || $kondisi == "Hilang")
        $denda = (float) (30 / 100) * $data_denda["harga"];

    mysqli_query($koneksi, "UPDATE t_detil_pinjam
    SET kondisi = '$kondisi',
        keterangan = '$keterangan',
        qty = $qty,
        denda = $denda
    WHERE id_t_detil_pinjam = $id_t_detil_pinjam
    ");

    $id_t_buku = $data_denda["id_t_buku"];

    if ($qty < $qty_sebelum) {
        $selisih_edit_buku = $qty_sebelum - $qty;
        mysqli_query($koneksi, "UPDATE t_buku
        SET stok = stok + $selisih_edit_buku
        WHERE id_t_buku = $id_t_buku");
    } else {
        $selisih_edit_buku = $qty - $qty_sebelum;
        mysqli_query($koneksi, "UPDATE t_buku
        SET stok = stok - $selisih_edit_buku
        WHERE id_t_buku = $id_t_buku");
    }

    return [mysqli_affected_rows($koneksi), $data_denda["id_t_peminjaman"]];
}

function hapus_data_peminjaman_detail()
{
    global $koneksi;

    $id_t_peminjaman = $_GET["id_t_peminjaman"];
    $id_t_detil_pinjam = $_GET["id_t_detil_pinjam"];

    $t_detil_peminjaman = ambil_data("SELECT * FROM t_detil_pinjam WHERE id_t_peminjaman = $id_t_peminjaman");

    $t_detil_peminjaman2 = ambil_data("SELECT * FROM t_detil_pinjam WHERE id_t_detil_pinjam = $id_t_detil_pinjam")[0];

    $qty = $t_detil_peminjaman2["qty"];
    $id_t_buku = $t_detil_peminjaman2["id_t_buku"];

    mysqli_query($koneksi, "UPDATE t_buku
        SET stok = stok + $qty
        WHERE id_t_buku = $id_t_buku");

    mysqli_query($koneksi, "UPDATE `notification`
    SET keterangan = keterangan - 1
    WHERE id_notif = 1");
    mysqli_query($koneksi, "UPDATE `notification`
    SET keterangan = keterangan - 1
    WHERE id_notif = 2");

    $tdp_id_t_peminjaman = $t_detil_peminjaman2["id_t_peminjaman"];
    $tdp_id_t_detil_pinjam = $t_detil_peminjaman2["id_t_detil_pinjam"];
    $tdp_id_t_buku = $t_detil_peminjaman2["id_t_buku"];
    $tdp_tgl_kembali = date("Y-m-d H:i:s");
    $tdp_kondisi = $t_detil_peminjaman2["kondisi"];
    $tdp_denda = (float) $t_detil_peminjaman2["denda"];
    $tdp_qty = $t_detil_peminjaman2["qty"];
    $tdp_keterangan = $t_detil_peminjaman2["keterangan"];
    $tdp_update = $t_detil_peminjaman2["update_date"];
    $tdp_update_by = $_SESSION["akun"]["username"];

    $id_tp = ambil_data("SELECT * FROM t_peminjaman WHERE id_t_peminjaman = $id_t_peminjaman")[0];
    $tp_no_peminjaman = $id_tp["no_peminjaman"];
    $tp_id_t_anggota = $id_tp["id_t_anggota"];
    $tp_tgl_pinjam = $id_tp["tgl_pinjam"];
    $tp_tgl_kembali = $id_tp["tgl_kembali"];
    $tp_total_denda = (float) $id_tp["total_denda"];
    $tp_create_date = $id_tp["create_date"];
    $tp_create_by = $id_tp["create_by"];
    $tp_update_by = $_SESSION["akun"]["username"];
    $tp_update_date = date("Y-m-d");

    $data_denda = ambil_data("SELECT * FROM t_detil_pinjam AS tdp
    JOIN t_buku AS tb ON (tb.id_t_buku = tdp.id_t_buku)
    WHERE tdp.id_t_detil_pinjam = $id_t_detil_pinjam")[0];

    if (date("Y-m-d") > $tdp_tgl_kembali)
        $tdp_denda += (float) (30 / 100) * $data_denda["harga"];
    $tp_total_denda += $tdp_denda;

    mysqli_query($koneksi, "INSERT INTO t_detil_pinjam_history VALUES (
        $tdp_id_t_detil_pinjam, $tdp_id_t_peminjaman, $tdp_id_t_buku, '$tdp_tgl_kembali', '$tdp_kondisi', $tdp_denda, $tdp_qty, '$tdp_keterangan', '$tdp_update', '$tdp_update_by' 
    )");

    if (count($t_detil_peminjaman) > 1) {
        $cek_tdp = 2;
        mysqli_query($koneksi, "DELETE FROM t_detil_pinjam WHERE id_t_detil_pinjam = $id_t_detil_pinjam");
    } else {
        $cek_tdp = 1;
        mysqli_query($koneksi, "INSERT INTO t_peminjaman_history VALUES (
            $id_t_peminjaman, '$tp_no_peminjaman', $tp_id_t_anggota, '$tp_tgl_pinjam', '$tp_tgl_kembali', '$tp_total_denda', '$tp_create_date', '$tp_create_by', '$tp_update_by', '$tp_update_date'
        )");

        mysqli_query($koneksi, "DELETE FROM t_detil_pinjam WHERE id_t_peminjaman = $id_t_peminjaman");
        mysqli_query($koneksi, "DELETE FROM t_peminjaman WHERE id_t_peminjaman = $id_t_peminjaman");
    }

    return [mysqli_affected_rows($koneksi), $cek_tdp];
}

function hapus_data_peminjaman_history($id)
{
    global $koneksi;

    mysqli_query($koneksi, "DELETE FROM t_detil_pinjam_history WHERE id_t_detil_pinjam = $id");

    return mysqli_affected_rows($koneksi);
}

# BUKU

function tambah_data_buku()
{
    global $koneksi;

    $nama_buku = htmlspecialchars($_POST["nama_buku"]);
    $penulis = htmlspecialchars($_POST["penulis"]);
    $penerbit = htmlspecialchars($_POST["penerbit"]);
    $tahun_terbit = htmlspecialchars($_POST["tahun_terbit"]);
    $kode_rak = htmlspecialchars($_POST["kode_rak"]);
    $stok = (int) htmlspecialchars($_POST["stok"]);
    $sinopsis = htmlspecialchars($_POST["sinopsis"]);
    $tgl_create = date("Y-m-d");
    $jenis_buku = htmlspecialchars($_POST["jenis"]);
    $gambar = htmlspecialchars($_FILES["gambar"]["name"]);
    $username = "adm";

    // cek format gambar
    $format_gambar = ["jpg", "jpeg", "png", "gif"];
    $cek_gambar = explode(".", $gambar);
    $cek_gambar = strtolower(end($cek_gambar));
    if (!in_array($cek_gambar, $format_gambar) && strlen($gambar) != 0) {
        echo "<script>
            alert('File yang diupload bukan merupakan image!');
        </script>";
        return -1;
    }

    // upload file
    $nama_gambar = uniqid() . ".$cek_gambar";
    move_uploaded_file($_FILES["gambar"]["tmp_name"], "../src/image/buku/$nama_gambar");

    if ($cek_gambar == null)
        $nama_gambar = "unknown-book.jpg";

    // bagian sinopsis enter & spasi
    if (str_contains($sinopsis, "\n")) {
        $text = explode("\n", $sinopsis);
        $sinopsis = implode("<br>", $text);
    }
    if (str_contains($sinopsis, " ")) {
        $text = explode(" ", $sinopsis);
        $sinopsis = implode("&nbsp;", $text);
    }

    mysqli_query($koneksi, "INSERT INTO t_buku VALUES ('', '$nama_buku', '$jenis_buku', '$penulis', '$penerbit', '$tahun_terbit', 0, '$kode_rak', $stok, '$sinopsis', '$nama_gambar', '$tgl_create', '$username', '$tgl_create', '$username')
    ");

    return mysqli_affected_rows($koneksi);
}

function edit_data_buku()
{
    global $koneksi;

    $id_buku = (int) $_POST["id_t_buku"];
    $nama_buku = htmlspecialchars($_POST["nama_buku"]);
    $penulis = htmlspecialchars($_POST["penulis"]);
    $penerbit = htmlspecialchars($_POST["penerbit"]);
    $tahun_terbit = htmlspecialchars($_POST["tahun_terbit"]);
    $jenis_buku = htmlspecialchars($_POST["jenis"]);
    $kode_rak = htmlspecialchars($_POST["kode_rak"]);
    $stok = (int) htmlspecialchars($_POST["stok"]);
    $sinopsis = htmlspecialchars($_POST["sinopsis"]);
    $gambar = htmlspecialchars($_FILES["gambar"]["name"]);
    $tgl_update = date("Y-m-d");
    $username = "adm";

    // cek format gambar
    $format_gambar = ["jpg", "jpeg", "png", "gif"];
    $cek_gambar = explode(".", $gambar);
    $cek_gambar = strtolower(end($cek_gambar));
    if (!in_array($cek_gambar, $format_gambar) && strlen($gambar) != 0) {
        echo "<script>
            alert('File yang diupload bukan merupakan image!');
        </script>";
        return -1;
    }

    // cek jika admin mengupload gambar yang baru
    $nama_gambar = uniqid() . ".$cek_gambar";
    $gambar_lama = $_POST["gambar-lama"];

    if (strlen($gambar) == 0) {
        $gambar = $gambar_lama;
    } else if ($gambar != $gambar_lama && strlen($gambar) != 0) {
        $gambar = $nama_gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], "../src/image/buku/$gambar");
        unlink("../src/image/buku/$gambar_lama");
    }

    // bagian sinopsis enter & spasi
    if (str_contains($sinopsis, "\n")) {
        $text = explode("\n", $sinopsis);
        $sinopsis = implode("<br>", $text);
    }
    if (str_contains($sinopsis, " ")) {
        $text = explode(" ", $sinopsis);
        $sinopsis = implode("&nbsp;", $text);
    }

    mysqli_query($koneksi, "UPDATE t_buku
    SET nama_buku = '$nama_buku',
        penulis = '$penulis',
        penerbit = '$penerbit',
        tahun_terbit = '$tahun_terbit',
        jenis = '$jenis_buku',
        kode_rak = '$kode_rak',
        stok = $stok,
        sinopsis = '$sinopsis',
        gambar = '$gambar',
        update_date = '$tgl_update',
        update_by = '$username'
    WHERE id_t_buku = $id_buku
    ");

    return mysqli_affected_rows($koneksi);
}

function hapus_data_buku()
{
    global $koneksi;

    $id_buku = $_GET["id_t_buku"];
    $data_buku = ambil_data("SELECT * FROM t_buku WHERE id_t_buku = $id_buku")[0];
    $gambar = $data_buku["gambar"];

    if ($gambar != "unknown-book.jpg")
        unlink("./src/image/buku/$gambar");
    mysqli_query($koneksi, "DELETE FROM t_buku WHERE id_t_buku = $id_buku");

    return mysqli_affected_rows($koneksi);
}

# ANGGOTA

function tambah_data_anggota()
{
    global $koneksi;

    $tgl_daftar = date("Y-m-d");
    $tgl_lahir = htmlspecialchars($_POST["tgl_lahir"]);
    $nama_anggota = htmlspecialchars($_POST["nama"]);
    $alamat = htmlspecialchars($_POST["alamat"]);
    $jenis_kelamin = htmlspecialchars($_POST["jenis_kelamin"]);

    $id_max = ambil_data("SELECT MAX(id_t_account) AS id_max FROM t_account")[0]["id_max"];
    $no_tgllahir = substr(implode(explode("-", htmlspecialchars($_POST["tgl_lahir"]))), 4);
    $no_tgldaftar = date("Y");

    $no_max_anggota = ambil_data("SELECT no_anggota FROM t_anggota");
    if (count($no_max_anggota) > 0) {
        $no_id_anggota = substr($no_max_anggota[count($no_max_anggota) - 1]["no_anggota"], 11) + 1;
        if (strlen($no_id_anggota) == 1)
            $no_id_anggota = "00$no_id_anggota";
        else if (strlen($no_id_anggota) == 2)
            $no_id_anggota = "0$no_id_anggota";
    } else {
        $no_id_anggota = "001";
    }

    $no_anggota = "ANG$no_tgllahir" . $no_tgldaftar . $no_id_anggota;
    mysqli_query($koneksi, "INSERT INTO t_anggota VALUES (
        '', '$id_max', '$no_anggota', '$nama_anggota', '$tgl_daftar', '$tgl_lahir', '$jenis_kelamin', '$alamat', '-', 'Aktif' 
    )");

    return mysqli_affected_rows($koneksi);
}

function edit_data_anggota()
{
    global $koneksi;

    $id_anggota = $_POST["id_t_anggota"];
    $nama = htmlspecialchars($_POST["nama"]);
    $tgl_lahir = htmlspecialchars($_POST["tgl_lahir"]);
    $jenis_kelamin = htmlspecialchars($_POST["jenis_kelamin"]);
    $alamat = htmlspecialchars($_POST["alamat"]);
    $keterangan = htmlspecialchars($_POST["keterangan"]);
    $status = htmlspecialchars($_POST["status"]);

    mysqli_query($koneksi, "UPDATE t_anggota
    SET nama = '$nama',
        tgl_lahir = '$tgl_lahir',
        jenis_kelamin = '$jenis_kelamin',
        alamat = '$alamat',
        keterangan = '$keterangan',
        `status` = '$status'
    WHERE id_t_anggota = $id_anggota
    ");

    return mysqli_affected_rows($koneksi);
}

function hapus_data_anggota()
{
    global $koneksi;

    $id_anggota = $_GET["id_t_anggota"];

    $data = ambil_data("SELECT * FROM t_peminjaman AS tp
    JOIN t_anggota AS ta ON (ta.id_t_anggota = tp.id_t_anggota)
    WHERE tp.id_t_anggota = $id_anggota
    ");

    if (count($data) > 0) {
        $d = $data[0]["id_t_peminjaman"];
        hapus_data_peminjaman($d);
    }

    $data2 = ambil_data("SELECT * FROM t_peminjaman_history AS tph
    JOIN t_anggota AS ta ON (ta.id_t_anggota = tph.id_t_anggota)
    WHERE tph.id_t_anggota = $id_anggota
    ");
    $data3 = ambil_data("SELECT * FROM t_detil_pinjam_history AS tdph
    JOIN t_peminjaman_history AS tph ON (tph.id_t_peminjaman = tdph.id_t_peminjaman)
    JOIN t_anggota AS ta ON (ta.id_t_anggota = tph.id_t_anggota)
    WHERE tph.id_t_anggota = $id_anggota
    ");

    $notif = ambil_data("SELECT * FROM `notification` AS n
    JOIN t_anggota AS ta ON (ta.id_t_anggota = n.id_t_anggota)
    WHERE ta.id_t_anggota = $id_anggota");

    if (count($notif) > 0) {
        $notif = $notif[0]["id_notif"];
        mysqli_query($koneksi, "DELETE FROM `notification` WHERE id_notif = $notif");
    }

    if (count($data2) > 0) {
        $d = $data2[0]["id_t_peminjaman"];
        mysqli_query($koneksi, "DELETE FROM t_peminjaman_history WHERE id_t_peminjaman = $d");
    }
    if (count($data3) > 0) {
        $d = $data3[0]["id_t_peminjaman"];
        mysqli_query($koneksi, "DELETE FROM t_detil_pinjam_history WHERE id_t_peminjaman = $d");
    }

    mysqli_query($koneksi, "DELETE FROM t_anggota WHERE id_t_anggota = $id_anggota");

    return mysqli_affected_rows($koneksi);
}