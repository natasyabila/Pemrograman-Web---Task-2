<?php
// opsional: bisa set $pageTitle di tiap halaman sebelum include header
if (!isset($pageTitle)) {
    $pageTitle = "HAKAROKA Laundry";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle; ?></title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #F6FBFD;
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR LEBIH BERWARNA */
        .navbar {
            background: linear-gradient(90deg, #00BCD4, #5C6BC0);
            padding: 15px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: #FFFFFF !important;
        }
        .nav-link {
            color: #E0F7FA !important;
            font-weight: 500;
            margin-left: 15px;
        }
        .nav-link:hover {
            color: #FFEB3B !important;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="home.php">
            <i class="fas fa-soap me-2"></i> HAKAROKA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='home.php' ? 'active' : '' ?>" href="home.php">HOME</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='pesanan.php' ? 'active' : '' ?>" href="pesanan.php">PESANAN</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='proses.php' ? 'active' : '' ?>" href="proses.php">PROSES</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='riwayat.php' ? 'active' : '' ?>" href="riwayat.php">RIWAYAT</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container pb-5">
