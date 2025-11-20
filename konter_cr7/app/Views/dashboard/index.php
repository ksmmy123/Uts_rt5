<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="p-4">

<?php require_once "../app/Views/partials/navbar.php"; ?>

<div class="container">
    <h3 class="mb-4">Dashboard Penjualan</h3>

    <!-- Statistik Utama -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Transaksi</h6>
                        <h3><?= $totalTransaksi ?></h3>
                    </div>
                    <i class="bi bi-receipt display-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Penjualan</h6>
                        <h3>Rp <?= number_format($totalPenjualan) ?></h3>
                    </div>
                    <i class="bi bi-cash-stack display-4"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Produk Terjual</h6>
                        <h3><?= $totalProduk ?? 0 ?></h3>
                    </div>
                    <i class="bi bi-box-seam display-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi per Produk -->
    <h5>Transaksi per Produk</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Produk</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Penjualan (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $perProduk->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($row['total']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Transaksi Terbaru -->
    <h5>Transaksi Terbaru</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Total (Rp)</th>
                    <th>Status Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $terbaru->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td>Rp <?= number_format($row['total']) ?></td>
                    <td>
                        <?php if($row['qty'] <= $row['qty']): ?>
                            <span class="badge bg-success">Cukup</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Kurang</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
