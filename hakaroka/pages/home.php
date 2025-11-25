<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAKAROKA Laundry</title>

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

    /* HERO SECTION */
    .hero {
        padding: 60px 0;
        background: linear-gradient(180deg, #E8F9FD, #F6FBFD);
    }
    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        color: #00838F;
        line-height: 1.2;
    }
    .hero-desc {
        font-size: 1.25rem;
        font-weight: 300;
        margin-top: 15px;
        color: #555;
    }

    /* STAT CARD DASAR */
    .stat-card {
        border-radius: 22px;
        padding: 25px;
        border: none;
        background-color: white;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .stat-card h2 {
        font-weight: 700;
        margin-bottom: 5px;
    }
    .stat-card p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
    }
    .stat-icon {
        font-size: 45px;
        margin-bottom: 10px;
    }

    /* VARIAN WARNA CARD */
    .stat-masuk {
        border-top: 4px solid #29B6F6;
    }
    .stat-masuk .stat-icon {
        color: #29B6F6;
    }

    .stat-proses {
        border-top: 4px solid #FFB300;
    }
    .stat-proses .stat-icon {
        color: #FFB300;
    }

    .stat-selesai {
        border-top: 4px solid #66BB6A;
    }
    .stat-selesai .stat-icon {
        color: #66BB6A;
    }

    /* CARD LIST UMUM */
    .modern-card {
        border-radius: 22px;
        background-color: white;
        border: none;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
    }
    .modern-title {
        font-weight: 600;
        color: #0097A7;
    }

    /* TOMBOL CUSTOM */
    .btn-add {
        background-color: #FF7043;
        border-color: #FF7043;
        color: #fff;
        font-weight: 500;
        border-radius: 50px;
        padding-inline: 18px;
    }
    .btn-add:hover {
        background-color: #F4511E;
        border-color: #F4511E;
        color: #fff;
    }

    .btn-primary-rounded {
        background: linear-gradient(90deg, #00ACC1, #5C6BC0);
        border: none;
        border-radius: 50px;
        color: #fff;
        font-weight: 500;
    }
    .btn-primary-rounded:hover {
        filter: brightness(0.95);
        color: #fff;
    }

    /* LINK AKSI */
    .link-more {
        color: #5C6BC0;
        font-weight: 500;
        text-decoration: none;
    }
    .link-more:hover {
        text-decoration: underline;
        color: #3949AB;
    }
</style>
</head>

<body>

<?php
include '../functions/crud.php';
include '../layouts/header.php';

$stats = getStats();
$antrian = getOrdersByStatus(['Diterima'], 5);
$diproses = getOrdersByStatus(['Diproses'], 3);
?>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">
        <h1 class="hero-title">Laundry Express No.1<br>Untuk Kamu</h1>
        <p class="hero-desc">Cepat, wangi, dan bersih. Proses aman, harga ramah kantong.</p>
    </div>
</section>

<div class="container py-5">

    <!-- STATISTIK -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card stat-masuk">
                <i class="fa-solid fa-box-open stat-icon"></i>
                <h2><?= $stats['masuk'] ?></h2>
                <p>Pesanan Masuk</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-proses">
                <i class="fa-solid fa-repeat stat-icon"></i>
                <h2><?= $stats['proses'] ?></h2>
                <p>Sedang Diproses</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-selesai">
                <i class="fa-solid fa-check-circle stat-icon"></i>
                <h2><?= $stats['selesai'] ?></h2>
                <p>Selesai</p>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4">

        <!-- ANTRIAN -->
        <div class="col-lg-8">
            <div class="modern-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="modern-title mb-0">
                        <i class="fa-solid fa-list text-primary me-2"></i> Antrian
                    </h5>
                    <a href="tambah.php" class="btn btn-sm btn-add">+ Tambah</a>
                </div>

                <table class="table table-borderless align-middle mb-0">
                    <?php foreach($antrian as $row): ?>
                    <tr>
                        <td>
                            <strong><?= $row['customer_name'] ?></strong><br>
                            <small class="text-muted"><?= strtoupper($row['service_type']) ?></small>
                        </td>
                        <td class="text-end">
                            <span class="badge bg-secondary">Menunggu</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($antrian)) echo "<tr><td colspan='2' class='text-center text-muted'>Tidak ada antrian</td></tr>"; ?>
                </table>

                <div class="text-center mt-3">
                    <a href="pesanan.php" class="link-more">Lihat semua &rarr;</a>
                </div>
            </div>
        </div>

        <!-- MESIN / PROSES -->
        <div class="col-lg-4">
            <div class="modern-card p-4">
                <h5 class="modern-title mb-3">
                    <i class="fa-solid fa-gear text-warning me-2"></i> Sedang Diproses
                </h5>

                <?php foreach($diproses as $row): ?>
                <div class="d-flex align-items-center mb-3">
                    <i class="fa-solid fa-circle-notch fa-spin text-warning fa-2x me-3"></i>
                    <div>
                        <strong><?= $row['customer_name'] ?></strong><br>
                        <small class="text-muted">Sedang mencuci...</small>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if(empty($diproses)) echo "<p class='text-center text-muted'>Semua mesin standby.</p>"; ?>

                <button onclick="window.location.href='proses.php'" class="btn btn-primary-rounded w-100 mt-3">
                    Lihat Proses
                </button>
            </div>
        </div>

    </div>
</div>

<?php include '../layouts/footer.php'; ?>

</body>
</html>
