<?php
session_start();
require "function.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/2784/2784539.png">
    <link href="./src/bootstrap/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <title>Perpustakaan</title>
    <style>
        .side-navbar {
            width: 185px;
            height: 100%;
            position: fixed;
            margin-left: -300px;
            transition: 0.5s;
        }

        .nav-link:active,
        .nav-link:focus,
        .nav-link:hover {
            background-color: #ffffff26;
        }

        .my-container {
            transition: 0.4s;
        }

        .active-nav {
            margin-left: 0;
        }

        /* for main section */
        .active-cont {
            margin-left: 180px;
        }

        #menu-btn {
            margin-left: -62px;
            position: fixed;
        }

        .judul {}
    </style>
</head>

<body>
    <header class="position-fixed w-100" style="z-index: 1;">
        <nav class="navbar navbar-light bg-light border">
            <?php if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") { ?>
                <a class="navbar-brand p-1 m-2" href="index.php">Perpustakaan</a>
                <?php } else { ?>
                <a class="navbar-brand p-1 m-2" href="index.php">Perpustakaan SD Negeri 1 Mersi</a>
                <?php } ?>
            
                    <?php if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") { ?>
                        <div class="dropdown" style="margin-right: 20px;">
                            <a href="index.php?data_anggota_denda" class="btn btn-lg position-relative" id="mail">
                                <ion-icon src="./src/ionicons/mail.svg"></ion-icon>
                                <span id="notif"></span>
                            </a>
                            <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenu2"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <ion-icon src="./src/ionicons/person.svg"></ion-icon>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-start" aria-labelledby="dropdownMenu2">
                                <li><a href="index.php?ganti_password" class="dropdown-item border-bottom" type="button">
                                        <ion-icon src="./src/ionicons/lock-closed.svg"></ion-icon> Ganti Password
                                    </a></li>
                                <li><a onclick="return confirm('Ingin Logout?')" href="logout.php" class="dropdown-item"
                                        type="button">
                                        <ion-icon src="./src/ionicons/power.svg"></ion-icon> Logout
                                    </a></li>
                            </ul>
                        </div>
                    <?php } ?>
        </nav>
    </header>

    <main>
        <div class="side-navbar d-flex justify-content-between flex-wrap flex-column bg-light border" id="sidebar"
            style="z-index: 1; margin-top: 71px;">
            <ul class="nav flex-column text-white w-100">
                <li class="p-2">
                    <a href="index.php" class="nav-link px-0 align-middle">
                        <span class="ms-1 d-sm-inline">
                            <ion-icon src="./src/ionicons/home.svg"></ion-icon> Dashboard
                        </span> 
                    </a>
                </li>
                <li class="p-2">
                    <a href="index.php?data_peminjaman" class="nav-link px-0 align-middle">
                        <span class="ms-1 d-sm-inline">
                            <ion-icon name="list"></ion-icon> Peminjaman
                        </span>
                    </a> 
                    </li>
                    <li class="p-2">
                        <a href="index.php?data_buku" class="nav-link px-0 align-middle">
                            <span class="ms-1 d-sm-inline">
                                <ion-icon name="library-outline"></ion-icon> Buku
                            </span></a>
                    </li>
                <?php
                if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") { ?>
                    <li class="p-2">
                        <a href="index.php?data_anggota" class="nav-link px-0 align-middle">
                            <span class="ms-1 d-sm-inline">
                                <ion-icon name="person-outline"></ion-icon> Anggota
                            </span>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
        <div class="p-1 my-container">
            <?php
            if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") {
                $arr_halaman = ["data_peminjaman", "data_peminjaman_edit", "data_peminjaman_detail_edit", "data_peminjaan_detail", "data_buku", "data_buku_edit", "data_sinopsis", "data_anggota", "data_anggota_tambah", "data_anggota_history", "data_anggota_denda", "data_anggota_edit", "data_buku_sinopsis", "profile", "ganti_password", "input_data_peminjaman", "input_data_buku", "input_data_anggota"];
                foreach ($arr_halaman as $ah) {
                    if (isset($_GET[$ah])) {
                        ?>
                        <a class="btn btn-primary border-0" id="menu-btn"
                            style="margin-left: 0px; box-sizing: border-box; margin-top: 71px;">
                            <ion-icon name="menu-sharp"></ion-icon>
                        </a>
                    <?php }
                }
            } ?>
        </div>

        <div class="col py-3 my-5">
            <?php
            if (isset($_GET["daftar_anggota_hapus"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/daftar_anggota_hapus.php";
            else if (isset($_GET["daftar_anggota_tambah"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/daftar_anggota_tambah.php";
            else if (isset($_GET["data_peminjaman_hapus"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_peminjaman_hapus.php";
            else if (isset($_GET["data_peminjaman_detail"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_peminjaman_detail.php";
            else if (isset($_GET["data_peminjaman_detail_edit"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_peminjaman_detail_edit.php";
            else if (isset($_GET["data_peminjaman_detail_hapus"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_peminjaman_detail_hapus.php";
            else if (isset($_GET["data_peminjaman_edit"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_peminjaman_edit.php";
            else if (isset($_GET["data_buku_edit"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_buku_edit.php";
            else if (isset($_GET["data_buku_hapus"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_buku_hapus.php";
            else if (isset($_GET["input_data_buku"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/input_data_buku.php";
            else if (isset($_GET["data_anggota"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_anggota.php";
            else if (isset($_GET["data_anggota_edit"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_anggota_edit.php";
            else if (isset($_GET["data_anggota_history"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_anggota_history.php";
            else if (isset($_GET["data_anggota_history_hapus"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_anggota_history_hapus.php";
            else if (isset($_GET["data_anggota_hapus"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_anggota_hapus.php";
            else if (isset($_GET["input_data_anggota"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/input_data_anggota.php";
            else if (isset($_GET["ganti_password"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/ganti_password.php";
            else if (isset($_GET["data_peminjaman"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_peminjaman.php";
            else if (isset($_GET["input_data_peminjaman"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/input_data_peminjaman.php";
            else if (isset($_GET["data_buku"]))
                require "halaman/data_buku.php";
            else if (isset($_GET["data_buku_sinopsis"]))
                require "halaman/data_buku_sinopsis.php";
            else if (isset($_GET["data_anggota_denda"]) && $_SESSION["akun"]["nama_role"] == "admin")
                require "halaman/data_anggota_denda.php";
            else
                require "halaman/dashboard.php"; ?>
        </div>
    </main>
    <script src="./src/bootstrap/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <?php if (isset($_SESSION["akun"]) && $_SESSION["akun"]["nama_role"] == "admin") { ?>
        <script>
            const menu_btn = document.querySelector("#menu-btn");
            const sidebar = document.querySelector("#sidebar");
            const container = document.querySelector(".my-container");
            menu_btn.addEventListener("click", () => {
                sidebar.classList.toggle("active-nav");
                container.classList.toggle("active-cont");
            });

            function loadDoc() {
                setInterval(() => {
                    const xhttp = new XMLHttpRequest();
                    xhttp.onload = function () {
                        document.querySelector('#notif').innerHTML = this.responseText;
                    }
                    xhttp.open('GET', 'notification.php', true);
                    xhttp.send();
                }, 1000);
            }
            loadDoc();
        </script>
    <?php } ?>
</body>

</html>