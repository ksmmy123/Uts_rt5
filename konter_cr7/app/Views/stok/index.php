<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .table-hover tbody tr:hover { background-color: #f1f3f5; }
        .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
        .card-header { font-weight: bold; font-size: 1.1rem; }
        .badge { font-size: 0.85rem; }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Manajemen Stok</h3>
        <div>
            <a href="index.php?c=stok&m=create" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Stok
            </a>
            <a href="index.php?c=dashboard" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Card Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            List Stok
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= $row['jumlah'] ?></td>
                            <td>
                                <?php if($row['jumlah'] > 0): ?>
                                    <span class="badge bg-success">Cukup</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?c=stok&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a onclick="return confirm('Hapus stok ini?')" href="index.php?c=stok&m=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if($data->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data stok.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
