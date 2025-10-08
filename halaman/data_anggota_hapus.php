<?php
$hapus_data_anggota = hapus_data_anggota();
echo $hapus_data_anggota > 0
     ?"<script>
        alert('Data berhasil dihapus!');
        location.href = 'index.php?data_anggota';
    </script>"
    :"<script>
        alert('Data gagal dihapus!');
        location.href = 'index.php?data_anggota';
    </script>";
