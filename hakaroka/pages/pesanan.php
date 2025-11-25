<?php
$pageTitle = "Pesanan Masuk - HAKAROKA Laundry";
include '../layouts/header.php';
include '../functions/crud.php';

$keyword = isset($_GET['q']) ? $_GET['q'] : "";
$data = getOrdersByStatus(['Diterima'], 10, $keyword);
?>

<style>
    .page-title {
        font-weight: 600;
        color: #0097A7;
    }

    .btn-add {
        background-color: #FF7043;
        border-color: #FF7043;
        color: #fff;
        font-weight: 500;
        border-radius: 30px;
        padding-inline: 18px;
    }
    .btn-add:hover {
        background-color: #F4511E;
        border-color: #F4511E;
    }

    .search-box .form-control {
        border-radius: 30px 0 0 30px;
        padding: 10px 20px;
    }
    .search-box .btn {
        border-radius: 0 30px 30px 0;
        background: #5C6BC0;
        border: none;
    }
    .search-box .btn:hover {
        filter: brightness(0.9);
    }

    .modern-card {
        border-radius: 22px;
        background-color: white;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
        border: none;
    }

    .btn-proses {
        background-color: #FFB300;
        border-radius: 30px;
        color: black;
        border: none;
        font-weight: 600;
    }
    .btn-proses:hover {
        background-color: #FFA000;
        color: black;
    }

    .badge-layanan {
        background-color: #00ACC1;
        border-radius: 10px;
        padding: 4px 10px;
        color: white;
        font-size: 0.75rem;
    }
</style>


<!-- HEADER TITLE & BUTTON -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title">
        <i class="fas fa-clipboard-list me-2 text-primary"></i> Daftar Pesanan Masuk
    </h3>
    <a href="tambah.php" class="btn btn-add">
        <i class="fas fa-plus"></i> Tambah Pesanan
    </a>
</div>

<!-- SEARCH BAR -->
<form action="" method="GET" class="mb-4 search-box">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari Nama / No HP..." value="<?= $keyword ?>">
        <button class="btn text-white" type="submit">
            <i class="fas fa-search"></i>
        </button>
    </div>
</form>

<!-- LIST CARD -->
<div class="modern-card p-0 overflow-hidden">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Pelanggan</th>
                <th>Berat</th>
                <th>Layanan</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $no=1; foreach($data as $row): ?>
            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <strong><?= $row['customer_name']; ?></strong><br>
                    <small class="text-muted"><?= $row['customer_phone']; ?></small>
                </td>

                <td><?= $row['weight_kg']; ?> Kg</td>

                <td>
                    <span class="badge-layanan">
                        <?= strtoupper($row['service_type']); ?>
                    </span>
                </td>

                <td>Rp <?= number_format($row['total_price']); ?></td>

                <td>
                    <a href="../process/action.php?act=proses&id=<?= $row['id']; ?>" 
                       class="btn btn-sm btn-proses">
                       <i class="fas fa-play"></i> PROSES
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if(empty($data)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted py-3">
                    Tidak ada pesanan.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../layouts/footer.php'; ?>
