<?php
error_reporting(0);
$data_buku = ambil_data("SELECT * FROM t_buku ORDER BY id_t_buku DESC");
if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") { ?>
    <main>
        <div class="container-fluid">
            <div class="row flex-nowrap">
                <div class="col py-3 p-5">
                    <div class="border-bottom h2">Data Buku</div>
                    <div class="table-responsive-lg">
                        <table cellpadding="3" class="d-block py-2 border-bottom">
                            <tr>
                                <th>Cari Buku</th>
                                <td><input type="search" class="form-control" data-form="form-cari"></td>
                            </tr>


                            <?php if ($_SESSION["akun"]["nama_role"] == "admin") { ?>
                                <tr>
                                    <td colspan="2"><a href="index.php?input_data_buku" class="btn btn-warning btn-sm">+ Tambah
                                            Data Buku</a></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                    <br>
                    <div class="table-responsive-lg">
                        <table cellpadding="3" class="table table-striped table-bordered" id="buku-container">
                            <tr>
                                <th>No</th>
                                <th>Cover</th>
                                <th>Nama Buku</th>
                                <th>Jenis Buku</th>
                                <th>Penulis</th>
                                <th>Tahun Terbit</th>
                                <th>Penerbit</th>
                                <th>Kode Rak</th>
                                <th>Stok</th>
                                <th>Sinopsis</th>
                                <?php if ($_SESSION["akun"]["nama_role"] == "admin") { ?>
                                    <th>Action</th>
                                <?php } ?>
                            </tr>
                            <?php
                            $i = 1;
                            foreach ($data_buku as $db) { ?>
                                <tr class="table-buku">
                                    <td>
                                        <?= $i; ?>
                                    </td>
                                    <td><img src="<?= "./src/image/buku/" . $db["gambar"]; ?>" width="150" height="200"></td>
                                    <td>
                                        <?= $db["nama_buku"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["jenis"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["penulis"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["tahun_terbit"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["penerbit"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["kode_rak"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["stok"]; ?>
                                    </td>
                                    <td><a class="btn btn-secondary"
                                            href="index.php?data_buku_sinopsis&id_t_buku=<?= $db["id_t_buku"]; ?>">Sinopsis</a>
                                    </td>
                                    <?php if ($_SESSION["akun"]["nama_role"] == "admin") { ?>
                                        <td>
                                            <div class="d-flex justify-content-evenly">
                                                <a href="index.php?data_buku_edit&id_t_buku=<?= $db["id_t_buku"]; ?>"
                                                    class="btn btn-primary mx-1">Edit</a>
                                                <a onclick="return confirm('Ingin Menghapus Data Buku?')"
                                                    href="index.php?data_buku_hapus&id_t_buku=<?= $db["id_t_buku"]; ?>"
                                                    class="btn btn-danger mx-1">Hapus</a>
                                            </div>
                                        </td>
                                    <?php } ?>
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
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-primary', 'mx-1');
                button.setAttribute('id', 'btn-paging');
                button.innerText = i;

                if (i == 1) {
                    button.classList.add('btn', 'btn-danger');
                }

                button.addEventListener('click', function () {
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
        const formCari = document.querySelector('input[data-form="form-cari"]');

        formCari.addEventListener('input', cariDataBuku);

        function cariDataBuku() {
            tableBuku.forEach(tb => {
                const cariBuku = formCari.value.toLowerCase();
                if (
                    (!tb.children[3].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[2].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[4].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[5].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[6].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[7].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[8].innerText.toLowerCase().includes(cariBuku.toLowerCase()))
                ) {
                    tb.setAttribute('hidden', '');
                } else {
                    tb.removeAttribute('hidden');
                }
            });
            if (this.value == '') displayPage(currentPage);
        }
    </script>
<?php } else { ?>
    <main>
        <div class="container-fluid">
            <div class="row flex-nowrap">
                <div class="col py-3 p-5">
                    <div class="border-bottom h2">Data Buku</div>
                    <div class="table-responsive-lg">
                        <table cellpadding="3" class="d-block py-2 border-bottom">
                            <tr>
                                <th>Cari Buku</th>
                                <td><input type="search" class="form-control" data-form="form-cari"></td>
                            </tr>
                        </table>
                    </div>
                    <br>
                    <div class="table-responsive-lg">
                        <table cellpadding="3" class="table table-striped table-bordered" id="buku-container">
                            <tr class="bg-success text-light text-center">
                                <th>No</th>
                                <th>Cover</th>
                                <th>Nama Buku</th>
                                <th>Jenis Buku</th>
                                <th>Penulis</th>
                                <th>Tahun Terbit</th>
                                <th>Penerbit</th>
                                <th>Kode Rak</th>
                                <th>Stok</th>
                                <th>Sinopsis</th>
                                <?php if ($_SESSION["akun"]["nama_role"] == "admin") { ?>
                                    <th>Action</th>
                                <?php } ?>
                            </tr>
                            <?php
                            $i = 1;
                            foreach ($data_buku as $db) { ?>
                                <tr class="table-buku">
                                    <td>
                                        <?= $i; ?>
                                    </td>
                                    <td><img src="<?= "./src/image/buku/" . $db["gambar"]; ?>" width="150" height="200"></td>
                                    <td>
                                        <?= $db["nama_buku"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["jenis"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["penulis"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["tahun_terbit"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["penerbit"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["kode_rak"]; ?>
                                    </td>
                                    <td>
                                        <?= $db["stok"]; ?>
                                    </td>
                                    <td><a class="btn btn-secondary"
                                            href="index.php?data_buku_sinopsis&id_t_buku=<?= $db["id_t_buku"]; ?>">Sinopsis</a>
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
                const button = document.createElement('button');
                button.classList.add('btn', 'btn-primary', 'mx-1');
                button.setAttribute('id', 'btn-paging');
                button.innerText = i;

                if (i == 1) {
                    button.classList.add('btn', 'btn-danger');
                }

                button.addEventListener('click', function () {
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
        const formCari = document.querySelector('input[data-form="form-cari"]');

        formCari.addEventListener('input', cariDataBuku);

        function cariDataBuku() {
            tableBuku.forEach(tb => {
                const cariBuku = formCari.value.toLowerCase();
                if (
                    (!tb.children[3].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[2].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[4].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[5].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[6].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[7].innerText.toLowerCase().includes(cariBuku.toLowerCase())) &&
                    (!tb.children[8].innerText.toLowerCase().includes(cariBuku.toLowerCase()))
                ) {
                    tb.setAttribute('hidden', '');
                } else {
                    tb.removeAttribute('hidden');
                }
            });
            if (this.value == '') displayPage(currentPage);
        }
    </script>
<?php } ?>