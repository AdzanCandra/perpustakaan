<?php
    date_default_timezone_set("Asia/Jakarta");
    $hari = date("Y-m-d H:i:s");
    $data_siswa_denda = ambil_data("SELECT * FROM t_peminjaman AS tp
JOIN t_detil_pinjam AS tdp ON (tdp.id_t_peminjaman = tp.id_t_peminjaman)
JOIN t_anggota AS ta ON (ta.id_t_anggota = tp.id_t_anggota)
JOIN t_buku AS tb ON (tb.id_t_buku = tdp.id_t_buku)
ORDER BY tdp.id_t_detil_pinjam DESC");
    ?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Data Anggota Denda</div><br>
                <div class="table-responsive-lg">
                <table cellpadding="3" class="table table-striped table-bordered table-sm" id="denda-container">
                    <tr>
                        <th>No</th>
                        <th>No Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Nama Buku</th>
                        <th>Jenis</th>
                        <th>Batas Pengembalian</th>
                        <th>Batas Waktu Terlewat</th>
                    </tr>
                    <?php
                    $i = 1;
                    $arr_denda = [];
                    foreach ($data_siswa_denda as $dsd) {
                        if (!($hari > $dsd["tgl_kembali"]))
                            continue;
                        array_push($arr_denda, $dsd["tgl_kembali"]);
                        ?>
                    <input type="hidden" value="<?= $dsd["tgl_kembali"]; ?>" class="tgl-kembali">
                        <tr class="table-anggota">
                            <td><?= $i; ?></td>
                            <td><?= $dsd["no_anggota"]; ?></td>
                            <td><?= $dsd["nama"]; ?></td>
                            <td><?= $dsd["nama_buku"]; ?></td>
                            <td><?= $dsd["jenis"]; ?></td>
                            <td><?= $dsd["tgl_kembali"]; ?></td>
                            <td id="waktu" class="text-danger"></td>
                        </tr>
                        <?php $i++;
                    }

                    $count_arr_denda = count($arr_denda);
                    mysqli_query($koneksi, "UPDATE `notification`
                    SET keterangan = $count_arr_denda
                    WHERE id_notif = 1");
                    ?>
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
const dendaContainer = document.querySelector('#denda-container');
        const denda = dendaContainer.querySelectorAll('.table-anggota');
        const dendaPerPage = 15;
        const totalPages = Math.ceil(denda.length / dendaPerPage);
        const paginationContainer = document.querySelector('#paging-container');

        let currentPage = 1;

        function displayPage(pageNumber) {
            const startIndex = (pageNumber - 1) * dendaPerPage;
            const endIndex = startIndex + dendaPerPage;

            for (let i = 0; i < denda.length; i++) {
                if (i >= startIndex && i < endIndex) {
                    denda[i].removeAttribute('hidden');
                } else {
                    denda[i].setAttribute('hidden', '');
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


const waktu = document.querySelectorAll('#waktu');
const tglKembali = document.querySelectorAll('.tgl-kembali');

function waktuAnggota() {
    const batasWaktu = setInterval(() => {
        waktu.forEach(v => {
            const sekarang = new Date().getTime();
            const batas = new Date(v.previousElementSibling.innerText).getTime();
            const selisih = batas - sekarang;
            
            let hari = Math.abs(Math.floor(selisih / (1000 * 60 * 60 * 24)));
            let jam = Math.abs(Math.floor(selisih % (1000 * 60 * 60 * 24) / (1000 * 60 * 60)));
            let menit = Math.abs(Math.floor(selisih % (1000 * 60 * 60) / (1000 * 60)));
            let detik = Math.abs(Math.floor(selisih % (1000 * 60) / (1000)));
            
            hari -= 1;
            jam -= 1;
            menit -= 1;

            if (hari > 0) v.innerText = `${hari} Hari ${jam} Jam`;
            else if (jam > 0) v.innerText = `${jam} Jam ${menit} Menit`;
            else if (menit > 0) v.innerText = `${menit} Menit ${detik} Detik`;
            else if (menit < 1) v.innerText = `${detik} Detik`;
        });
    }, 1000);
}

waktuAnggota();
</script>
