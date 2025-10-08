<?php
$id_t_peminjaman = $_GET["id_t_peminjaman"];
$hapus_data_peminjaman_detail = hapus_data_peminjaman_detail();
if ($hapus_data_peminjaman_detail[0] > 0 && $hapus_data_peminjaman_detail[1] == 2) {
    echo "<script>
    alert('Data peminjaman berhasil dihapus!');
    location.href = 'index.php?data_peminjaman_edit&id_t_peminjaman=$id_t_peminjaman';
    </script>";
} else if ($hapus_data_peminjaman_detail[0] > 0 && $hapus_data_peminjaman_detail[1] == 1) {
    echo "<script>
    alert('Data peminjaman berhasil dihapus!');
    location.href = 'index.php?data_peminjaman';
    </script>";
} else {
    echo "<script>
    alert('Data peminjaman gagal dihapus!');
    location.href = 'index.php?data_peminjaman_edit&id_t_peminjaman=$id_t_peminjaman';
    </script>";
}
?>