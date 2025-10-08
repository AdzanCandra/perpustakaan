<?php
if ($_SESSION["akun"]["nama_role"] == "admin") {
    $data_peminjaman = ambil_data("SELECT tp.id_t_peminjaman, ta.nama AS ta_nama, ta.no_anggota, tp.no_peminjaman, tp.tgl_pinjam, tp.tgl_kembali FROM t_anggota AS ta
    JOIN t_peminjaman AS tp ON (tp.id_t_anggota = ta.id_t_anggota)
    ORDER BY tp.id_t_peminjaman DESC");
    $dp3 = ambil_data("SELECT SUM(tdp.qty) AS jumlah_buku, tp.id_t_peminjaman FROM t_detil_pinjam AS tdp 
    JOIN t_peminjaman AS tp ON (tp.id_t_peminjaman = tdp.id_t_peminjaman)
    GROUP BY tp.no_peminjaman
    ORDER BY tp.id_t_peminjaman DESC
");
    ?>
    <main>
        <div class="container-fluid">
            <div class="row flex-nowrap">
                <div class="col py-3 p-5">
                    <div class="border-bottom h2">Data Peminjaman</div>
                    <div class="table-responsive-lg">
                        <table cellpadding="3" class="d-block py-2 border-bottom">
                            <tr>
                                <th>Cari Peminjaman</th>
                                <td><input type="search" class="form-control" data-form="form-cari"></td>
                            </tr>
                            <tr>
                                <td colspan="2"><a href="index.php?input_data_peminjaman" class="btn btn-warning btn-sm">+
                                        Tambah Data Peminjaman</a></td>
                                <td></td>
                            </tr>
                        </table>
                    </div>
                    <br>
                    <div class="table-responsive-lg">
                        <table cellpadding="3" class="table table-striped table-bordered" id="peminjaman-container">
                            <tr>
                                <th>No</th>
                                <th>No Peminjaman</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Pengembalian</th>
                                <th>No Anggota</th>
                                <th>Nama Lengkap</th>
                                <th>Jumlah Buku yang Dipinjam</th>
                                <th>Action</th>
                            </tr>
                            <?php
                            $i = 1;
                            foreach ($data_peminjaman as $dp) { ?>
                                <tr class="table-peminjaman">
                                    <td>
                                        <?= $i; ?>
                                    </td>
                                    <td>
                                        <?= $dp["no_peminjaman"]; ?>
                                    </td>
                                    <td>
                                        <?= $dp["tgl_pinjam"]; ?>
                                    </td>
                                    <td>
                                        <?= $dp["tgl_kembali"]; ?>
                                    </td>
                                    <td>
                                        <?= $dp["no_anggota"]; ?>
                                    </td>
                                    <td>
                                        <?= $dp["ta_nama"]; ?>
                                    </td>
                                    <td>
                                        <?= $dp3[$i - 1]["jumlah_buku"]; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-evenly">
                                            <a onclick="return confirm('Ingin Menghapus Data Peminjaman?')"
                                                href="index.php?data_peminjaman_hapus&id_t_peminjaman=<?= $dp["id_t_peminjaman"]; ?>"
                                                class="btn btn-danger mx-1">Hapus</a>
                                            <a href="index.php?data_peminjaman_edit&id_t_peminjaman=<?= $dp["id_t_peminjaman"]; ?>"
                                                class="btn btn-primary mx-1">Edit</a>
                                            <a href="index.php?data_peminjaman_detail&id_t_peminjaman=<?= $dp["id_t_peminjaman"]; ?>"
                                                class="btn btn-warning text-light mx-1">Detail</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php $i++;
                            } ?>
                        </table>
                    </div>
                    <div id="paging-container" class="d-flex flex-wrap bd-highlight">
                    <!-- Tombol Paging -->
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
// Bagian Page
const peminjamanContainer = document.querySelector('#peminjaman-container');
        const peminjaman = peminjamanContainer.querySelectorAll('.table-peminjaman');
        const peminjamanPerPage = 10;
        const totalPages = Math.ceil(peminjaman.length / peminjamanPerPage);
        const paginationContainer = document.querySelector('#paging-container');

        let currentPage = 1;

        function displayPage(pageNumber) {
            const startIndex = (pageNumber - 1) * peminjamanPerPage;
            const endIndex = startIndex + peminjamanPerPage;

            for (let i = 0; i < peminjaman.length; i++) {
                if (i >= startIndex && i < endIndex) {
                    peminjaman[i].removeAttribute('hidden');
                } else {
                    peminjaman[i].setAttribute('hidden', '');
                }
            }
        }

        function createPaginationButtons() {
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-primary', 'mx-1');
                button.setAttribute('id', 'btn-paging');
                button.innerText = i;

                if (i == 1) {
                    button.classList.add('btn', 'btn-danger');
                }

                button.addEventListener('click', function() {
                    const pageNumber = parseInt(this.innerText);
                    warnaPaging(currentPage, pageNumber);
                    currentPage = pageNumber;
                    displayPage(currentPage);
                });

                paginationContainer.appendChild(button);
            }
        }

        function warnaPaging(currentPage, pageSebelum) {
            const btnPaging = document.querySelectorAll('#btn-paging');
            btnPaging[currentPage - 1].classList.remove('btn-danger');
            btnPaging[currentPage - 1].classList.add('btn-primary');
            
            btnPaging[pageSebelum - 1].classList.remove('btn-primary');
            btnPaging[pageSebelum - 1].classList.add('btn-danger');
        }

        displayPage(currentPage);
        // Membuat tombol-tombol untuk navigasi halaman
        createPaginationButtons();

        // Bagian Search
        const waktu = document.querySelectorAll('#waktu');
const batasPengembalian = document.querySelector('#batas-pengembalian');
const tablePeminjaman = document.querySelectorAll('.table-peminjaman');
const formCari = document.querySelector('*[data-form="form-cari"]');

formCari.addEventListener('input', cariDataBuku);
 
function cariDataBuku() {
    tablePeminjaman.forEach(tb => {
        const cari = formCari.value.toLowerCase();
        if (
            (!tb.children[0].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[1].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[2].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[3].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[4].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[5].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[6].innerText.toLowerCase().includes(cari.toLowerCase())) 
            
        ) {
            tb.setAttribute('hidden', '');
        } else {
            tb.removeAttribute('hidden');
        }
    });
    if (this.value == '') displayPage(currentPage);
}

function waktuAnggota() {
    if (batasPengembalian.innerText == '') return;
    setInterval(() => { 
        waktu.forEach(v => {
            const sekarang = new Date().getTime();
            const batas = new Date(batasPengembalian.innerText).getTime();
            const selisih = batas - sekarang;

            let hari = Math.abs(Math.floor(selisih / (1000 * 60 * 60 * 24)));
            let jam = Math.abs(Math.floor(selisih % (1000 * 60 * 60 * 24) / (1000 * 60 * 60)));
            let menit = Math.abs(Math.floor(selisih % (1000 * 60 * 60) / (1000 * 60)));
            let detik = Math.abs(Math.floor(selisih % (1000 * 60) / (1000)));
            
            if (selisih < 0) {
                hari -= 1;
                jam -= 1;
                menit -= 1;
                
                v.classList.add('text-danger');
            }

            if (hari > 0) v.innerText = `${hari} Hari ${jam} Jam`;
            else if (jam > 0) v.innerText = `${jam} Jam ${menit} Menit`;
            else if (menit > 0) v.innerText = `${menit} Menit ${detik} Detik`;
            else if (menit < 1) v.innerText = `${detik} Detik`;

    });
    }, 1000);
}

waktuAnggota();
    </script>
<?php } else {
    $id_user = $_SESSION["akun"]["id_t_account"];
    $id_peminjaman = ambil_data("SELECT * FROM t_account AS tac
JOIN t_anggota AS ta ON (ta.id_t_account = tac.id_t_account)
JOIN t_peminjaman AS tp ON (tp.id_t_anggota = ta.id_t_anggota)
WHERE tac.id_t_account = $id_user
");
    $data_detail_peminjaman = [];
    if (count($id_peminjaman) > 0) {
        $id_peminjaman = $id_peminjaman[0]["id_t_anggota"];
        $data_detail_peminjaman = ambil_data("SELECT * FROM t_peminjaman AS tp
    JOIN t_detil_pinjam AS tdp ON (tp.id_t_peminjaman = tdp.id_t_peminjaman)
    JOIN t_buku AS tb ON (tb.id_t_buku = tdp.id_t_buku)
    JOIN t_anggota AS ta ON (ta.id_t_anggota = tp.id_t_anggota)
    WHERE tp.id_t_anggota = $id_peminjaman
    ORDER BY tdp.id_t_detil_pinjam DESC");
    }
    ?>
    <main>
        <div class="container-fluid">
            <div class="row flex-nowrap">
                <div class="col py-3 p-5">
                    <div class="border-bottom h2">Data Peminjaman</div>
                    <br>
                    <div class="table-responsive-lg">
                        <table cellpadding="3" class="table table-striped table-bordered">
                            <tr>
                                <th>No</th>
                                <th>No Peminjaman</th>
                                <th>Nama Buku</th>
                                <th>Penulis</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Pengembalian</th>
                                <th>Waktu</th>
                                <th>Qty</th>
                            </tr>
                            <?php
                            if ($id_peminjaman > 0) {
                                $i = 1;
                                foreach ($data_detail_peminjaman as $ddp) { ?>
                                    <tr class="table-peminjaman">
                                        <td>
                                            <?= $i; ?>
                                        </td>
                                        <td>
                                            <?= $ddp["no_peminjaman"]; ?>
                                        </td>
                                        <td>
                                            <?= $ddp["nama_buku"]; ?>
                                        </td>
                                        <td>
                                            <?= $ddp["penulis"]; ?>
                                        </td>
                                        <td>
                                            <?= $ddp["tgl_pinjam"]; ?>
                                        </td>
                                        <td>
                                            <?= $ddp["tgl_kembali"]; ?>
                                        </td>
                                        <td id="waktu"></td>
                                        <td>
                                            <?= $ddp["qty"]; ?>
                                        </td>
                                    </tr>
                                    <?php $i++;
                                } ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script src="./src/js/data_peminjaman_anggota.js"></script>
    <?php }
} ?>