<?php
$pageTitle = "Tambah Pesanan - HAKAROKA Laundry";
include '../layouts/header.php';
?>

<style>
    .form-card {
        border-radius: 22px;
        background: white;
        box-shadow: 0 6px 14px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .form-header {
        padding: 20px 25px;
        background: linear-gradient(90deg, #00ACC1, #5C6BC0);
        color: #fff;
    }

    .form-header h4 {
        margin: 0;
        font-weight: 600;
    }

    label {
        font-weight: 500;
        color: #555;
        margin-bottom: 6px;
        font-size: 0.9rem;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 10px 14px;
        border: 1px solid #ddd;
    }

    .btn-save {
        background: linear-gradient(90deg, #42A5F5, #5C6BC0);
        color: white;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        padding: 12px;
    }
    .btn-save:hover {
        filter: brightness(0.95);
        color: white;
    }

    .btn-cancel {
        color: #5C6BC0;
        font-weight: 500;
        text-decoration: none;
        display: block;
        margin-top: 10px;
    }
    .btn-cancel:hover {
        text-decoration: underline;
    }
</style>


<div class="form-card mx-auto mb-5" style="max-width: 800px;">

    <!-- HEADER -->
    <div class="form-header">
        <h4><i class="fas fa-plus-circle me-2"></i>Tambah Pesanan Baru</h4>
    </div>

    <!-- BODY -->
    <div class="card-body p-4">

        <form action="../process/order_create.php" method="POST">

            <div class="row mb-3">
                <div class="col">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>
                <div class="col">
                    <label>No. HP</label>
                    <input type="text" name="customer_phone" class="form-control">
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col">
                    <label>Berat (Kg)</label>
                    <input type="number" step="0.1" name="weight_kg" class="form-control" required>
                </div>
                <div class="col">
                    <label>Jumlah Pakaian</label>
                    <input type="number" name="item_count" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label>Jenis Layanan</label>
                <select name="service_type" class="form-select">
                    <option value="cks">Cuci Kering Setrika</option>
                    <option value="ckl">Cuci Kering Lipat</option>
                    <option value="s">Setrika Saja</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Total Harga (Rp)</label>
                <input type="number" name="total_price" class="form-control" required>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label>Metode Bayar</label>
                    <select name="payment_method" class="form-select">
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div class="col">
                    <label>Status Bayar</label>
                    <select name="payment_status" class="form-select">
                        <option value="belum lunas">Belum Lunas</option>
                        <option value="lunas">Lunas</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Tanggal Pengambilan</label>
                <input type="date" name="pickup_date" class="form-control">
            </div>

            <input type="hidden" name="parfum_type" value="A">
            <input type="hidden" name="description" value="-">

            <button type="submit" name="simpan" class="btn-save w-100">
                <i class="fas fa-save me-1"></i> Simpan Pesanan
            </button>

            <a href="dashboard.php" class="btn-cancel text-center">Batal</a>

        </form>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>
