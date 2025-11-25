<?php
include '../config/database.php';

$act = isset($_GET['act']) ? $_GET['act'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

if (isset($_POST['simpan'])) {
    // Proses Tambah Data (Create)
    $nama = $_POST['customer_name'];
    $hp = $_POST['customer_phone'];
    $berat = $_POST['weight_kg'];
    $item = $_POST['item_count'];
    $layanan = $_POST['service_type'];
    $parfum = $_POST['parfum_type'];
    $ket = $_POST['description'];
    $harga = $_POST['total_price'];
    $bayar = $_POST['payment_method'];
    $status_bayar = $_POST['payment_status'];
    $tgl = $_POST['pickup_date'];

    $query = "INSERT INTO orders (customer_name, customer_phone, weight_kg, item_count, service_type, parfum_type, description, total_price, payment_method, payment_status, pickup_date) 
              VALUES ('$nama', '$hp', '$berat', '$item', '$layanan', '$parfum', '$ket', '$harga', '$bayar', '$status_bayar', '$tgl')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: ../pages/pesanan.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} elseif ($act == 'proses') {
    // Update status ke Diproses
    mysqli_query($conn, "UPDATE orders SET status = 'Diproses' WHERE id = $id");
    header("Location: ../pages/proses.php");

} elseif ($act == 'selesai') {
    // Update status ke Selesai
    mysqli_query($conn, "UPDATE orders SET status = 'Selesai' WHERE id = $id");
    header("Location: ../pages/riwayat.php");

} elseif ($act == 'ambil') {
    // Update status ke Diambil
    mysqli_query($conn, "UPDATE orders SET status = 'Diambil' WHERE id = $id");
    header("Location: ../pages/riwayat.php");
}
?>