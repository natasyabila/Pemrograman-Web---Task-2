<?php
$pageTitle = "Riwayat Pesanan - HAKAROKA Laundry";
include '../layouts/header.php';
include '../functions/crud.php';

$keyword = isset($_GET['q']) ? $_GET['q'] : "";
$data = getOrdersByStatus(['Selesai', 'Diambil'], null, $keyword);
?>

<style>
    .page-title {
        font-weight: 600;
        color: #3949AB;
    }

    /* SEARCH BAR */
    .search-box .form-control {
        border-radius: 30px 0 0 30px;
        padding: 10px 20px;
    }
    .search-box .btn {
        border-radius: 0 30px 30px 0;
        background: #3949AB;
        border: none;
        color: white;
    }
    .search-box .btn:hover {
        filter: brightness(0.9);
    }

    /* MAIN CARD */
    .modern-card {
        border-radius: 22px;
        background-color: white;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
        border: none;
        overflow: hidden;
    }

    /* BADGES */
    .badge-selesai {
        background-color: #66BB6A;
        color: #fff;
        padding: 6px 10px;
        border-radius: 10px;
        font-weight: 500;
    }
    .badge-diambil {
        background-color: #5C6BC0;
        color: #fff;
        padding: 6px 10px;
        border-radius: 10px;
        font-weight: 500;
    }

    /* BUTTON GRADIENT */
    .btn-ambil {
        background: linear-gradient(90deg, #42A5F5, #5C6BC0);
        color: white;
        border: none;
        font-weight: 600;
        border-radius: 30px;
        padding: 6px 15px;
    }
    .btn-ambil:hover {
        filter: brightness(0.95);
        color: white;
    }

    /* ROW COLORS */
    .row-ready {
        background-color: #F1F8E9 !important;
    }
    .row-done {
        background-color: #F3F4F6 !important;
    }
</style>


<!-- TITLE -->
<h3 class="page-title mb-3">
    <i class="fas fa-history me-2 text-primary"></i> Riwayat Pesanan
</h3>

<!-- SEARCH -->
<form action="" method="GET" class="mb-4 search-box">
    <div class="input-group w-50">
        <input type="text" name="q" class="form-control" placeholder="Cari Riwayat..." value="<?= $keyword ?>">
        <button class="btn" type="submit"><i class="fas fa-search"></i></button>
    </div>
</form>

<!-- MAIN CARD -->
<div class="modern-card">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Pelanggan</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($data as $row): ?>
            <tr class="<?= $row['status'] == 'Selesai' ? 'row-ready' : 'row-done'; ?>">

                <td>
                    <strong><?= $row['customer_name']; ?></strong><br>
                    <small class="text-muted"><?= $row['customer_phone']; ?></small>
                </td>

                <td>Rp <?= number_format($row['total_price']); ?></td>

                <td>
                    <?php if($row['status'] == 'Selesai'): ?>
                        <span class="badge-selesai">Siap Diambil</span>
                    <?php else: ?>
                        <span class="badge-diambil">Sudah Diambil</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if($row['status'] == 'Selesai'): ?>
                        <a href="../process/action.php?act=ambil&id=<?= $row['id']; ?>" 
                           class="btn btn-ambil btn-sm">
                           <i class="fas fa-hand-holding me-1"></i> Ambil
                        </a>
                    <?php else: ?>
                        <span class="text-success fw-bold">
                            <i class="fas fa-check-circle"></i> Selesai
                        </span>
                    <?php endif; ?>
                </td>

            </tr>
            <?php endforeach; ?>

            <?php if(empty($data)): ?>
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    <i class="fas fa-box-open mb-2"></i><br>
                    Tidak ada riwayat pesanan.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../layouts/footer.php'; ?>
