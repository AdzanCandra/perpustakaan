<?php
session_start();
require "function.php";
if (!isset($_SESSION["akun"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["akun"]["nama_role"] == "admin") {
    date_default_timezone_set("Asia/Jakarta");
    $hari = date("Y-m-d H:i:s");
    $data_siswa_denda = ambil_data("SELECT * FROM t_peminjaman AS tp
    JOIN t_detil_pinjam AS tdp ON (tdp.id_t_peminjaman = tp.id_t_peminjaman)
    JOIN t_anggota AS ta ON (ta.id_t_anggota = tp.id_t_anggota)
    ORDER BY tdp.id_t_detil_pinjam DESC");

    $data_denda = ambil_data("SELECT * FROM `notification` WHERE id_notif = 1")[0]["keterangan"];
    $arr_denda = [];
    foreach ($data_siswa_denda as $dsd) {
        if (!($hari > $dsd["tgl_kembali"]))
            continue;
        array_push($arr_denda, $dsd["tgl_kembali"]);
    }

    $notif_denda = count($arr_denda);
        if ($notif_denda > $data_denda)
            echo "<span class='position-absolute top-35 start-95 translate-middle p-2 bg-danger border border-light rounded-circle'>
        </span>";

} 