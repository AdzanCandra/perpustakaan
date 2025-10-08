<?php
$data_peminjaman_hapus = hapus_data_peminjaman($_GET["id_t_peminjaman"]);
echo $data_peminjaman_hapus > 0 
? "<script>
alert('Data peminjaman berhasil dihapus!');
location.href = 'index.php?data_peminjaman';
</script>"
: "<script>
alert('Data peminjaman gagal dihapus!');
location.href = 'index.php?data_peminjaman';
</script>";
?>