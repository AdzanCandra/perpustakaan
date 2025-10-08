<?php
$data_anggota = ambil_data("SELECT * FROM t_anggota ORDER BY id_t_anggota DESC");
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Data Anggota</div>
                <div class="table-responsive-lg">
                <table cellpadding="3" class="d-block py-2 border-bottom">
                        <tr>
                            <th>Cari Anggota</th>
                            <td><input type="search" class="form-control" data-form="form-cari"></td>
                        </tr>
                        <?php if ($_SESSION["akun"]["nama_role"] == "admin") { ?>
                                <tr>
                                    <td colspan="2"><a href="index.php?input_data_anggota" class="btn btn-warning btn-sm">+ Tambah
                                            Data Anggota</a></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                    </table>
                </div>
                <br>
                <div class="table-responsive-lg">
                <table id="anggota-container" cellpadding="3" class="table table-striped table-bordered table-sm">
                    <tr>
                        <th>No</th>
                        <th>No Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Tanggal Daftar</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>Status Keanggotaan</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $i = 1;
                    foreach ($data_anggota as $da) { ?>
                        <tr class="table-anggota">
                            <td><?= $i; ?></td>
                            <td><?= $da["no_anggota"]; ?></td>
                            <td><?= $da["nama"]; ?></td>
                            <td><?= $da["tgl_daftar"]; ?></td>
                            <td><?= $da["tgl_lahir"]; ?></td>
                            <td><?= $da["alamat"]; ?></td>
                            <td><?= $da["status"]; ?></td>
                            <td>
                                <div class="d-flex justify-content-evenly">
                                    <a href="index.php?data_anggota_edit&id_t_anggota=<?= $da["id_t_anggota"]; ?>" class="btn btn-primary mx-1">Edit</a>
                                    <a href="index.php?data_anggota_history&id_t_anggota=<?= $da["id_t_anggota"]; ?>" class="btn btn-warning text-light mx-1">History</a>
                                    <a onclick="return confirm('Ingin Menghapus Data Anggota?')" href="index.php?data_anggota_hapus&id_t_anggota=<?= $da["id_t_anggota"]; ?>" class="btn btn-danger mx-1">Hapus</a>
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
//Bagian Paging
const anggotaContainer = document.querySelector('#anggota-container');
        const anggota = anggotaContainer.querySelectorAll('.table-anggota');
        const anggotaPerPage = 10;
        const totalPages = Math.ceil(anggota.length / anggotaPerPage);
        const paginationContainer = document.querySelector('#paging-container');

        let currentPage = 1;

        function displayPage(pageNumber) {
            const startIndex = (pageNumber - 1) * anggotaPerPage;
            const endIndex = startIndex + anggotaPerPage;

            for (let i = 0; i < anggota.length; i++) {
                if (i >= startIndex && i < endIndex) {
                    anggota[i].removeAttribute('hidden');
                } else {
                    anggota[i].setAttribute('hidden', '');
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
    const tableAnggota = document.querySelectorAll('.table-anggota');
const formCari = document.querySelector('*[data-form="form-cari"]');

formCari.addEventListener('input', cariDataAnggota);
 
function cariDataAnggota() {
    tableAnggota.forEach(tb => {
        const cari = formCari.value.toLowerCase();
        if (
            (!tb.children[0].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[1].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[2].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[4].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[5].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[3].innerText.toLowerCase().includes(cari.toLowerCase())) &&
            (!tb.children[6].innerText.toLowerCase().includes(cari.toLowerCase()))
        ) {
            tb.setAttribute('hidden', '');
        } else {
            tb.removeAttribute('hidden');
        }
    });
    if (this.value == '') displayPage(currentPage);
}
</script>