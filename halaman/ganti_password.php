<?php
if (isset($_POST["ganti-password"])) {
    $gp = ganti_password();
}
?>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col py-3 p-5">
                <div class="border-bottom h2">Ganti Password</div>
                <form action="index.php?ganti_password" method="post">
                    <input type="hidden" name="id_t_account" value="<?= $_SESSION["akun"]["id_t_account"]; ?>">
                    <?php if (isset($_POST["ganti-password"])) if ($gp == -1) { ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                *Password Lama Salah!
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                    <?php } else if ($gp == -2) { ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    *Konfirmasi Password Salah!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                    <?php } else if ($gp > 0) { ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        *Ganti Password Berhasil!
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    <script>
                                        setTimeout(() => {
                                            location.href = 'index.php';
                                        }, 800);
                                    </script>
                    <?php } ?>
                    <div class="table-responsive-lg">
                        <table cellpadding="5" class="my-2">
                            <tr>
                                <th>Password Lama</th>
                                <td><input type="password" class="form-control" name="password_lama" autocomplete="off"
                                        required></td>
                            </tr>
                            <tr>
                                <th>Password Baru</th>
                                <td><input type="password" class="form-control" name="password_baru" autocomplete="off"
                                        placeholder="Password Baru" required></td>
                            </tr>
                            <tr>
                                <th>Konfirmasi Password</th>
                                <td><input type="password" class="form-control" name="konfirmasi_password"
                                        autocomplete="off" placeholder="Konfirmasi Password" required></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    <a href="index.php" class="btn btn-light btn-sm">Kembali</a>
                                    <button class="btn btn-primary btn-sm" name="ganti-password">Ganti Password</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>