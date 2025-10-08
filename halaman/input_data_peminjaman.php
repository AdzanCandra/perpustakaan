<?php
if (isset($_POST["simpan-input-data-peminjaman"])) {
    $tambah_data_peminjaman = tambah_data_peminjaman();
    if ($tambah_data_peminjaman > 0)
            echo "<script>
            alert('Berhasil menambah data peminjaman!');
            location.href = 'index.php?data_peminjaman';
        </script>";
    else if ($tambah_data_peminjaman == -1)
        echo "<script>
        alert('Gagal menambah data, Nomor anggota kosong atau tidak terdaftar!');
        location.href = 'index.php?input_data_peminjaman';
    </script>";
    else if ($tambah_data_peminjaman == -2) 
        echo "<script>
        alert('Tidak ada jumlah buku yang dipinjam!');
        location.href = 'index.php?data_peminjaman';
    </script>";
}

$data_anggota = ambil_data("SELECT * FROM t_anggota WHERE `status` = 'Aktif'");
$data_buku = ambil_data("SELECT * FROM t_buku");
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Input Data Peminjaman</div>
                <form action="index.php?input_data_peminjaman" method="post" class="py-4">
                    <div class="table-responsive-lg">   
                    <div class="d-flex justify-content-between"> 
                    <table cellpadding="5">
                            <tr>
                                <th>No Anggota</th>
                                <td>
                                    <input type="text" class="form-control" name="no_anggota" autocomplete="off" list="anggota-list">
                                    <datalist id="anggota-list">
                                        <?php foreach ($data_anggota as $da) { ?>
                                            <option value="<?= $da["no_anggota"]; ?>"><?= $da["nama"]; ?></option>
                                        <?php } ?>
                                    </datalist>
                                </td>
                            </tr>
                        </table>
                        <table cellpadding="5">
                            <tr>
                                <th>Cari</th>
                                <td><input type="search" class="form-control" data-form="form-cari"></td>
                            </tr>
                        </table>
                    </div>
                    <div id="paging-container" class="d-flex flex-wrap bd-highlight">
            <!-- Tombol Paging -->

            </div>
                    </div>
                    <br>
                    <div class="table-responsive-lg">
                    <table class="table table-striped table-bordered" id="buku-container">
                        <tr>
                            <th>No</th>
                            <th>Nama Buku</th>
                            <th>Stok</th>
                            <th>Jumlah Pinjam</th>
                        </tr>
                        <?php
                        $i = 1;
                        foreach ($data_buku as $db) { ?>
                            <tr class="table-buku">
                                <td><?= $i; ?></td>
                                <td><?= $db["nama_buku"]; ?></td>
                                <td><?= $db["stok"]; ?></td>
                                <td><input class="form-control" type="number" min="1" max="<?= $db["stok"]; ?>" name="qty<?= $db["id_t_buku"]; ?>"></td>
                            </tr>
                            <?php $i++;
                        } ?>
                    </table>
                    </div>
                    <a href="index.php?data_peminjaman" class="btn btn-light">Batal</a>
                    <button class="btn btn-primary" name="simpan-input-data-peminjaman">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</main>
<script>
    // Bagian Page
        const bukuContainer = document.querySelector('#buku-container');
        const buku = bukuContainer.querySelectorAll('.table-buku');
        const bukuPerPage = 10;
        const totalPages = Math.ceil(buku.length / bukuPerPage);
        const paginationContainer = document.querySelector('#paging-container');

        let currentPage = 1;

        function displayPage(pageNumber) {
            const startIndex = (pageNumber - 1) * bukuPerPage;
            const endIndex = startIndex + bukuPerPage;

            for (let i = 0; i < buku.length; i++) {
                if (i >= startIndex && i < endIndex) {
                    buku[i].removeAttribute('hidden');
                } else {
                    buku[i].setAttribute('hidden', '');
                }
            }
        }

        function createPaginationButtons() {
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('span');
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
        const tableBuku = document.querySelectorAll('.table-buku');
const formCari = document.querySelector('*[data-form="form-cari"]');

formCari.addEventListener('input', cariDataBuku);
 
function cariDataBuku() {
    tableBuku.forEach(tb => {
        const namaBuku = formCari.value.toLowerCase();
        if (
            (!tb.children[1].innerText.toLowerCase().includes(namaBuku.toLowerCase()))
        ) {
            tb.setAttribute('hidden', '');
        } else {
            tb.removeAttribute('hidden');
        }
    });
    if (this.value == '') displayPage(currentPage);
}
</script>