<?php

$id_t_detil_pinjam_history = $_GET["id_t_detil_pinjam"];
$id_t_anggota = $_GET["id_t_anggota"];
$hapus_data_peminjaman_history = hapus_data_peminjaman_history($id_t_detil_pinjam_history);
echo $hapus_data_peminjaman_history > 0
?"<script>
        alert('Data History berhasil dihapus!');
        location.href = 'index.php?data_anggota_history&id_t_anggota=$id_t_anggota';
    </script>"
    :"<script>
        alert('Data History gagal dihapus!');
        location.href = 'index.php?data_anggota_history&id_t_anggota=$id_t_anggota';
    </script>";