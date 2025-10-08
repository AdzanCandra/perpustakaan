<?php
session_start();
if (!isset($_SESSION["akun"])) {
    header("Location: login.php");
    exit;
}

session_unset();
session_destroy();

echo "<script>
location.href = 'login.php';
</script>"; 