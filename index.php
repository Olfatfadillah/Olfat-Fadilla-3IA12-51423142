

<?php
require_once './config.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$shoes = getAllShoes($search);
$stats = getStatistics();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    deleteShoe($_POST['delete_id']);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Sepatu Saya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Koleksi Sepatu Saya</h1>
            <p>Pencatatan dan pengelolaan koleksi sepatu pribadi</p>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Koleksi</div>
                <div class="stat-value"><?php echo $stats['total']; ?></div>
            </div>
            <div class="stat-card warning">
                <div class="stat-label">Sepatu Kotor</div>
                <div class="stat-value"><?php echo $stats['kotor']; ?></div>
            </div>
            <div class="stat-card danger">
                <div class="stat-label">Belum Dicuci</div>
                <div class="stat-value"><?php echo $stats['belum_cuci']; ?></div>
            </div>
            <div class="stat-card success">
                <div class="stat-label">Total Nilai Koleksi</div>
                <div class="stat-value"><?php echo formatRupiah($stats['total_value']); ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Daftar Sepatu</h2>
                <a href="form.php" class="btn btn-primary">Tambah Sepatu Baru</a>
            </div>
            <div class="card-body">
                <div class="search-bar">
                    <form method="GET" style="display: flex; gap: 12px; width: 100%;">
                        <input type="text" name="search" placeholder="Cari sepatu berdasarkan nama atau merek..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <?php if ($search): ?>
                            <a href="index.php" class="btn btn-secondary">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if (count($shoes) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Sepatu</th>
                            <th>Merek</th>
                            <th>Jenis</th>
                            <th>Ukuran</th>
                            <th>Warna</th>
                            <th>Harga</th>
                            <th>Kondisi</th>
                            <th>Status Cuci</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shoes as $index => $shoe): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><strong><?php echo htmlspecialchars($shoe['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($shoe['brand']); ?></td>
                            <td><?php echo htmlspecialchars($shoe['type']); ?></td>
                            <td><?php echo htmlspecialchars($shoe['size']); ?></td>
                            <td><?php echo htmlspecialchars($shoe['color']); ?></td>
                            <td><?php echo formatRupiah($shoe['price']); ?></td>
                            <td>
                                <?php if ($shoe['condition_status'] === 'bersih'): ?>
                                    <span class="badge badge-success">Bersih</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Kotor</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($shoe['wash_status'] === 'sudah dicuci'): ?>
                                    <span class="badge badge-success">Sudah Dicuci</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Belum Dicuci</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button onclick="viewDetail(<?php echo $shoe['id']; ?>)" class="btn btn-primary btn-sm">Detail</button>
                                <a href="form.php?id=<?php echo $shoe['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus sepatu ini dari koleksi?');">
                                    <input type="hidden" name="delete_id" value="<?php echo $shoe['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <p style="font-size: 18px;">Belum ada sepatu dalam koleksi</p>
                    <a href="form.php" class="btn btn-primary" style="margin-top: 16px;">Tambah Sepatu Pertama</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detail Sepatu</h3>
            </div>
            <div id="detailContent"></div>
            <div class="button-group">
                <button onclick="closeModal()" class="btn btn-secondary">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function viewDetail(id) {
            fetch('detail.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const shoe = data.shoe;
                        const html = `
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <div class="detail-label">Nama Sepatu:</div>
                                    <div class="detail-value"><strong>${shoe.name}</strong></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Merek:</div>
                                    <div class="detail-value">${shoe.brand}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Jenis:</div>
                                    <div class="detail-value">${shoe.type}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Ukuran:</div>
                                    <div class="detail-value">${shoe.size}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Warna:</div>
                                    <div class="detail-value">${shoe.color}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Tanggal Beli:</div>
                                    <div class="detail-value">${shoe.purchase_date_formatted}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Harga:</div>
                                    <div class="detail-value">${shoe.price_formatted}</div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Kondisi:</div>
                                    <div class="detail-value">
                                        <span class="badge ${shoe.condition_status === 'bersih' ? 'badge-success' : 'badge-warning'}">
                                            ${shoe.condition_status === 'bersih' ? 'Bersih' : 'Kotor'}
                                        </span>
                                    </div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Status Cuci:</div>
                                    <div class="detail-value">
                                        <span class="badge ${shoe.wash_status === 'sudah dicuci' ? 'badge-success' : 'badge-danger'}">
                                            ${shoe.wash_status === 'sudah dicuci' ? 'Sudah Dicuci' : 'Belum Dicuci'}
                                        </span>
                                    </div>
                                </div>
                                ${shoe.notes ? `
                                <div class="detail-item">
                                    <div class="detail-label">Catatan:</div>
                                    <div class="detail-value">${shoe.notes}</div>
                                </div>
                                ` : ''}
                            </div>
                        `;
                        document.getElementById('detailContent').innerHTML = html;
                        document.getElementById('detailModal').classList.add('active');
                    }
                });
        }

        function closeModal() {
            document.getElementById('detailModal').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>