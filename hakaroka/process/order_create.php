<?php
include '../functions/crud.php';

if (isset($_POST['simpan'])) {
    if (createOrder($_POST)) {
        echo "<script>alert('Pesanan Berhasil Ditambah!'); window.location.href='../pages/pesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah pesanan'); window.history.back();</script>";
    }
}
?>