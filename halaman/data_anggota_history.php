<?php
 $id_user = $_GET["id_t_anggota"];

 $data_detail_peminjaman = [];

     $data_detail_peminjaman = ambil_data("SELECT * FROM t_peminjaman_history AS tph
 JOIN t_detil_pinjam_history AS tdph ON (tph.id_t_peminjaman = tdph.id_t_peminjaman)
 JOIN t_buku AS tb ON (tb.id_t_buku = tdph.id_t_buku)
 JOIN t_anggota AS ta ON (ta.id_t_anggota = tph.id_t_anggota)
 WHERE tph.id_t_anggota = $id_user");
 ?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">History Peminjaman</div>
                <br>
                <div class="table-responsive-lg">
                <table id="history-container" cellpadding="3" class="table table-striped table-bordered">
                    <tr>
                        <th>No</th>
                        <th>No Peminjaman</th>
                        <th>Nama Buku</th>
                        <th>Penulis</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Denda</th>
                        <th>Qty</th>
                        <th>Action</th>
                    </tr>
                    <?php
                        $i = 1;
                        foreach ($data_detail_peminjaman as $ddp) { 
                            $id_hapus = $ddp["id_t_detil_pinjam"];
                            ?>
                        
                        <tr class="table-peminjaman">
                            <td><?= $i; ?></td>
                            <td><?= $ddp["no_peminjaman"]; ?></td>
                            <td><?= $ddp["nama_buku"]; ?></td>
                            <td><?= $ddp["penulis"]; ?></td>
                            <td><?= $ddp["tgl_pinjam"]; ?></td>
                            <td><?= $ddp["tgl_kembali"]; ?></td>
                            <td><?= $ddp["denda"]; ?></td>
                            <td><?= $ddp["qty"]; ?></td>
                            <td>
                                <div class="d-flex justify-content-evenly">
                                    <a onclick="return confirm('Ingin Menghapus Data History?')" href="index.php?data_anggota_history_hapus&id_t_detil_pinjam=<?= $id_hapus; ?>&id_t_anggota=<?= $id_user; ?>" class="btn btn-danger">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php $i++;
                        } ?>
                </table>
                </div>
                <p>
                <div>
                    <a href="index.php?data_anggota" class="btn btn-light">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    // Bagian Page
const historyContainer = document.querySelector('#history-container');
        const history = historyContainer.querySelectorAll('.table-peminjaman');
        const historyPerPage = 10;
        const totalPages = Math.ceil(history.length / historyPerPage);
        const paginationContainer = document.querySelector('#paging-container');

        let currentPage = 1;

        function displayPage(pageNumber) {
            const startIndex = (pageNumber - 1) * historyPerPage;
            const endIndex = startIndex + historyPerPage;

            for (let i = 0; i < history.length; i++) {
                if (i >= startIndex && i < endIndex) {
                    history[i].removeAttribute('hidden');
                } else {
                    history[i].setAttribute('hidden', '');
                }
            }
        }

        function createPaginationButtons() {
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-primary', 'mx-1');
                button.innerText = i;

                button.addEventListener('click', function() {
                    const pageNumber = parseInt(this.innerText);
                    currentPage = pageNumber;
                    displayPage(currentPage);
                });

                paginationContainer.appendChild(button);
            }
        }

        displayPage(currentPage);
        // Membuat tombol-tombol untuk navigasi halaman
        createPaginationButtons();
</script>