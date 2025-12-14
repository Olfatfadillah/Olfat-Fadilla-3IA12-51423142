<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'koleksi_sepatu');

try {
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function getAllShoes($search = '') {
    global $conn;
    
    $sql = "SELECT * FROM shoes";
    
    if ($search) {
        $sql .= " WHERE name LIKE ? OR brand LIKE ?";
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($sql);
    
    if ($search) {
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm]);
    } else {
        $stmt->execute();
    }
    
    return $stmt->fetchAll();
}

function getShoeById($id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM shoes WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addShoe($data) {
    global $conn;
    
    $sql = "INSERT INTO shoes (name, brand, type, size, color, purchase_date, price, condition_status, wash_status, notes) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        $data['name'],
        $data['brand'],
        $data['type'],
        $data['size'],
        $data['color'],
        $data['purchase_date'],
        $data['price'],
        $data['condition_status'],
        $data['wash_status'],
        $data['notes']
    ]);
}

function updateShoe($id, $data) {
    global $conn;
    
    $sql = "UPDATE shoes SET 
            name = ?, 
            brand = ?, 
            type = ?, 
            size = ?, 
            color = ?, 
            purchase_date = ?, 
            price = ?, 
            condition_status = ?, 
            wash_status = ?, 
            notes = ? 
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        $data['name'],
        $data['brand'],
        $data['type'],
        $data['size'],
        $data['color'],
        $data['purchase_date'],
        $data['price'],
        $data['condition_status'],
        $data['wash_status'],
        $data['notes'],
        $id
    ]);
}

function deleteShoe($id) {
    global $conn;
    
    $stmt = $conn->prepare("DELETE FROM shoes WHERE id = ?");
    return $stmt->execute([$id]);
}

function getStatistics() {
    global $conn;
    
    $stats = [];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM shoes");
    $stats['total'] = $stmt->fetch()['total'];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM shoes WHERE condition_status = 'kotor'");
    $stats['kotor'] = $stmt->fetch()['total'];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM shoes WHERE wash_status = 'belum dicuci'");
    $stats['belum_cuci'] = $stmt->fetch()['total'];
    
    $stmt = $conn->query("SELECT COALESCE(SUM(price), 0) as total FROM shoes");
    $stats['total_value'] = $stmt->fetch()['total'];
    
    return $stats;
}
?>