<?php
$pageTitle = "Proses Mesin - HAKAROKA Laundry";
include '../layouts/header.php';
include '../functions/crud.php';

$keyword = isset($_GET['q']) ? $_GET['q'] : "";
$data = getOrdersByStatus(['Diproses'], null, $keyword);
?>

<style>
    .page-title {
        font-weight: 600;
        color: #8E24AA;
    }

    /* SEARCH BAR */
    .search-box .form-control {
        border-radius: 30px 0 0 30px;
        padding: 10px 20px;
    }
    .search-box .btn {
        border-radius: 0 30px 30px 0;
        background: #8E24AA;
        border: none;
        color: white;
    }
    .search-box .btn:hover {
        filter: brightness(0.9);
    }

    /* CARD MESIN */
    .machine-card {
        border-radius: 22px;
        padding: 25px;
        text-align: center;
        background-color: white;
        box-shadow: 0px 5px 14px rgba(0,0,0,0.08);
        cursor: pointer;
        transition: 0.3s;
        border: 3px solid transparent;
    }
    .machine-card:hover {
        transform: translateY(-5px);
        border-color: #AB47BC;
    }

    .spin-wrapper {
    position: relative;
    width: 120px;
    height: 120px;
    margin: auto;
    margin-bottom: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
}

    .spin-icon {
        font-size: 3.5rem;
        color: #AB47BC;
        animation: spin 1.8s linear infinite;
        position: absolute;
        font-size: 4rem; /* sedikit lebih besar dan presisi */
    }
    @keyframes spin {
        100% { transform: rotate(360deg); }
    }

    .cloth-icon {
      font-size: 1.7rem;
      color: #555;
      position: absolute;
      z-index: 10;
    }

    .badge-run {
        background-color: #FFB300;
        color: #000;
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 500;
    }

    /* MODAL WARNA */
    .modal-header {
        background: linear-gradient(90deg, #FFCA28, #FFB300);
        color: black;
        font-weight: 600;
    }

    .indicator-list .list-group-item {
        border: none;
        padding: 10px 0;
        font-size: 0.95rem;
    }
</style>


<!-- TITLE -->
<h3 class="page-title mb-3">
    <i class="fas fa-cogs me-2 text-warning"></i> Status Proses Mesin
</h3>

<!-- SEARCH -->
<form action="" method="GET" class="mb-4 search-box">
    <div class="input-group w-50">
        <input type="text" name="q" class="form-control" placeholder="Cari yang sedang diproses..." value="<?= $keyword ?>">
        <button class="btn" type="submit"><i class="fas fa-search"></i></button>
    </div>
</form>


<!-- MAIN CONTENT -->
<div class="row">

    <!-- Jika kosong -->
    <?php if(empty($data)): ?>
        <div class="col-12 text-center py-5 text-muted">
            <i class="fas fa-bed fa-3x mb-3 text-secondary"></i>
            <h5>Tidak ada pesanan yang sedang diproses.</h5>
        </div>
    <?php endif; ?>


    <?php foreach($data as $row): ?>
    <div class="col-md-4 mb-4">

        <div class="machine-card" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id']; ?>">
            <div class="spin-wrapper">
                <i class="fas fa-circle-notch spin-icon"></i>
                <i class="fas fa-tshirt cloth-icon"></i>
            </div>

            <h5 class="fw-bold"><?= $row['customer_name']; ?></h5>
            <div class="badge-run mt-2">Mesin Berjalan</div>
            <p class="text-muted small mt-2">Klik untuk detail & selesaikan</p>
        </div>


        <!-- MODAL DETAIL -->
        <div class="modal fade" id="modal<?= $row['id']; ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-tshirt me-2"></i> Detail Proses</h5>
                        <button type="button" class="btn-close"></button>
                    </div>

                    <div class="modal-body">

                        <p><strong>Nama:</strong> <?= $row['customer_name']; ?></p>
                        <p><strong>Layanan:</strong> <?= strtoupper($row['service_type']); ?></p>
                        <p><strong>Waktu Mulai:</strong> <?= substr($row['created_at'], 11, 5); ?></p>

                        <hr>

                        <h6 class="mb-2"><i class="fas fa-sync-alt text-warning me-1"></i> Indikator Proses</h6>

                        <ul class="list-group indicator-list">
                            <li class="list-group-item">
                                <i class="fas fa-check text-success me-2"></i> Mesin Cuci (2 menit)
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-spinner fa-spin text-warning me-2"></i> Pengering (30 detik)
                            </li>
                            <li class="list-group-item">
                                <i class="far fa-circle text-muted me-2"></i> Setrika (30 detik)
                            </li>
                        </ul>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Tutup
                        </button>

                        <a href="../process/action.php?act=selesai&id=<?= $row['id']; ?>" 
                           class="btn btn-success fw-bold">
                            <i class="fas fa-check-double"></i> Selesaikan
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
    <?php endforeach; ?>
</div>


<?php include '../layouts/footer.php'; ?>
