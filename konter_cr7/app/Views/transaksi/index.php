<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="p-4">

<?php require_once "../app/Views/partials/navbar.php"; ?>

<div class="container">

    <h3 class="mb-3">Transaksi Penjualan</h3>

    <div class="mb-3 d-flex gap-2">
        <a href="index.php?c=transaksi&m=create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Transaksi
        </a>
        <a href="index.php?c=dashboard&m=index" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="GET" class="mb-3 d-flex align-items-center gap-2">
        <input type="hidden" name="c" value="transaksi">
        <select name="produk" class="form-select w-auto">
            <option value="">-- Semua Produk --</option>
            <?php
            $produk->data_seek(0);
            while ($p = $produk->fetch_assoc()):
                $selected = ($p['id'] == ($_GET['produk'] ?? '')) ? 'selected' : '';
            ?>
                <option value="<?= $p['id'] ?>" <?= $selected ?>><?= htmlspecialchars($p['nama']) ?></option>
            <?php endwhile; ?>
        </select>
        <button class="btn btn-secondary">Filter</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Status Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= $row['qty'] ?></td>
                <td>Rp <?= number_format($row['harga']) ?></td>
                <td>Rp <?= number_format($row['total']) ?></td>
                <td>
                    <?php if ($row['qty'] <= $row['jumlah_stok']): ?>
                        <span class="badge bg-success">Cukup</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Kurang</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="index.php?c=transaksi&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="index.php?c=transaksi&m=delete&id=<?= $row['id'] ?>"
                       onclick="return confirm('Hapus transaksi ini?')"
                       class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Hapus
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>
</body>
</html>
