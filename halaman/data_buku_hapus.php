<?php
$hapus_data_buku = hapus_data_buku();
echo $hapus_data_buku > 0
     ?"<script>
        alert('Data berhasil dihapus!');
        location.href = 'index.php?data_buku';
    </script>"
    :"<script>
        alert('Data gagal dihapus!');
        location.href = 'index.php?data_buku';
    </script>";
