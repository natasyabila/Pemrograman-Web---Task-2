<?php
include '../config/database.php';

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Hitung jumlah untuk Card di Home
function getStats() {
    global $conn;
    $masuk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE status = 'Diterima'"));
    $proses = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE status = 'Diproses'"));
    $selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE status = 'Selesai' OR status = 'Diambil'"));
    return ['masuk' => $masuk, 'proses' => $proses, 'selesai' => $selesai];
}

// Ambil data berdasarkan status dan pencarian
function getOrdersByStatus($statuses, $limit = null, $keyword = "") {
    // Mengubah array status menjadi string SQL: 'Diterima', 'Diproses'
    $statusList = "'" . implode("','", $statuses) . "'";
    
    $sql = "SELECT * FROM orders WHERE status IN ($statusList)";
    
    if ($keyword) {
        $sql .= " AND (customer_name LIKE '%$keyword%' OR customer_phone LIKE '%$keyword%')";
    }
    
    $sql .= " ORDER BY created_at ASC"; // FIFO
    
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    return query($sql);
}

// Create a new order from form data
function createOrder($data) {
    global $conn;

    $customer_name = mysqli_real_escape_string($conn, trim($data['customer_name'] ?? ''));
    $customer_phone = mysqli_real_escape_string($conn, trim($data['customer_phone'] ?? ''));

    $weight_kg = isset($data['weight_kg']) && $data['weight_kg'] !== '' ? (float)$data['weight_kg'] : null;
    $item_count = isset($data['item_count']) && $data['item_count'] !== '' ? (int)$data['item_count'] : null;

    $service_type = mysqli_real_escape_string($conn, $data['service_type'] ?? 'cks');
    $parfum_type = mysqli_real_escape_string($conn, $data['parfum_type'] ?? 'A');
    $description = mysqli_real_escape_string($conn, $data['description'] ?? '-');

    $total_price = isset($data['total_price']) && $data['total_price'] !== '' ? (float)$data['total_price'] : 0.0;
    $payment_method = mysqli_real_escape_string($conn, $data['payment_method'] ?? 'tunai');
    $payment_status = mysqli_real_escape_string($conn, $data['payment_status'] ?? 'belum lunas');

    $pickup_date = null;
    if (!empty($data['pickup_date'])) {
        $pickup_date = mysqli_real_escape_string($conn, $data['pickup_date']);
    }

    $weight_sql = is_null($weight_kg) ? 'NULL' : $weight_kg;
    $item_sql = is_null($item_count) ? 'NULL' : $item_count;
    $pickup_sql = is_null($pickup_date) ? 'NULL' : "'" . $pickup_date . "'";

    $sql = "INSERT INTO orders (customer_name, customer_phone, weight_kg, item_count, service_type, parfum_type, description, total_price, payment_method, payment_status, pickup_date) VALUES ('" . $customer_name . "', '" . $customer_phone . "', " . $weight_sql . ", " . $item_sql . ", '" . $service_type . "', '" . $parfum_type . "', '" . $description . "', " . $total_price . ", '" . $payment_method . "', '" . $payment_status . "', " . $pickup_sql . ")";

    if (mysqli_query($conn, $sql)) {
        return true;
    }

    return false;
}
?>