<?php
require_once 'config.php';

$error = '';
$success = '';
$shoe = null;

$brands = ['Nike', 'Adidas', 'Puma', 'Reebok', 'Converse', 'New Balance', 'Vans', 'Skechers', 'Asics', 'Under Armour'];
$types = ['Sepatu Bola', 'Sepatu Basket', 'Sepatu Lari', 'Sepatu Futsal', 'Sepatu Casual', 'Sepatu Formal', 'Sneakers', 'Sepatu Gunung'];
$sizes = ['36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46'];

if (isset($_GET['id'])) {
    $shoe = getShoeById($_GET['id']);
    if (!$shoe) {
        header('Location: index.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name']),
        'brand' => $_POST['brand'],
        'type' => $_POST['type'],
        'size' => $_POST['size'],
        'color' => trim($_POST['color']),
        'purchase_date' => $_POST['purchase_date'],
        'price' => $_POST['price'],
        'condition_status' => $_POST['condition_status'],
        'wash_status' => $_POST['wash_status'],
        'notes' => trim($_POST['notes'])
    ];
    
    if (empty($data['name']) || empty($data['brand']) || empty($data['type']) || empty($data['size']) || empty($data['color'])) {
        $error = 'Nama, merek, jenis, ukuran, dan warna harus diisi';
    } else {
        if ($shoe) {
            if (updateShoe($shoe['id'], $data)) {
                $success = 'Data sepatu berhasil diperbarui';
                $shoe = getShoeById($shoe['id']);
            } else {
                $error = 'Gagal memperbarui data';
            }
        } else {
            if (addShoe($data)) {
                $success = 'Sepatu berhasil ditambahkan ke koleksi';
                $_POST = [];
            } else {
                $error = 'Gagal menambahkan sepatu';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $shoe ? 'Edit' : 'Tambah'; ?> Sepatu - Koleksi Sepatu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo $shoe ? 'Edit' : 'Tambah'; ?> Sepatu</h1>
            <p>Kelola data koleksi sepatu Anda</p>
        </header>

        <div class="card" style="max-width: 900px; margin: 0 auto;">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Nama Sepatu *</label>
                        <input type="text" name="name" value="<?php echo $shoe ? htmlspecialchars($shoe['name']) : (isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''); ?>" placeholder="Contoh: Air Max 2024" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Merek *</label>
                            <select name="brand" required>
                                <option value="">Pilih Merek</option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?php echo $b; ?>" <?php echo ($shoe && $shoe['brand'] === $b) || (isset($_POST['brand']) && $_POST['brand'] === $b) ? 'selected' : ''; ?>><?php echo $b; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jenis Sepatu *</label>
                            <select name="type" required>
                                <option value="">Pilih Jenis</option>
                                <?php foreach ($types as $t): ?>
                                    <option value="<?php echo $t; ?>" <?php echo ($shoe && $shoe['type'] === $t) || (isset($_POST['type']) && $_POST['type'] === $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Ukuran *</label>
                            <select name="size" required>
                                <option value="">Pilih Ukuran</option>
                                <?php foreach ($sizes as $s): ?>
                                    <option value="<?php echo $s; ?>" <?php echo ($shoe && $shoe['size'] === $s) || (isset($_POST['size']) && $_POST['size'] === $s) ? 'selected' : ''; ?>><?php echo $s; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Warna *</label>
                            <input type="text" name="color" value="<?php echo $shoe ? htmlspecialchars($shoe['color']) : (isset($_POST['color']) ? htmlspecialchars($_POST['color']) : ''); ?>" placeholder="Contoh: Hitam Putih" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Pembelian</label>
                            <input type="date" name="purchase_date" value="<?php echo $shoe ? $shoe['purchase_date'] : (isset($_POST['purchase_date']) ? $_POST['purchase_date'] : date('Y-m-d')); ?>">
                        </div>

                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" value="<?php echo $shoe ? $shoe['price'] : (isset($_POST['price']) ? $_POST['price'] : ''); ?>" min="0" placeholder="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Kondisi Sepatu</label>
                            <select name="condition_status">
                                <option value="bersih" <?php echo ($shoe && $shoe['condition_status'] === 'bersih') || (!$shoe && !isset($_POST['condition_status'])) || (isset($_POST['condition_status']) && $_POST['condition_status'] === 'bersih') ? 'selected' : ''; ?>>Bersih</option>
                                <option value="kotor" <?php echo ($shoe && $shoe['condition_status'] === 'kotor') || (isset($_POST['condition_status']) && $_POST['condition_status'] === 'kotor') ? 'selected' : ''; ?>>Kotor</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status Pencucian</label>
                            <select name="wash_status">
                                <option value="sudah dicuci" <?php echo ($shoe && $shoe['wash_status'] === 'sudah dicuci') || (!$shoe && !isset($_POST['wash_status'])) || (isset($_POST['wash_status']) && $_POST['wash_status'] === 'sudah dicuci') ? 'selected' : ''; ?>>Sudah Dicuci</option>
                                <option value="belum dicuci" <?php echo ($shoe && $shoe['wash_status'] === 'belum dicuci') || (isset($_POST['wash_status']) && $_POST['wash_status'] === 'belum dicuci') ? 'selected' : ''; ?>>Belum Dicuci</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea name="notes" placeholder="Tambahkan catatan tentang sepatu ini..."><?php echo $shoe ? htmlspecialchars($shoe['notes']) : (isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''); ?></textarea>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary"><?php echo $shoe ? 'Perbarui' : 'Simpan'; ?></button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>