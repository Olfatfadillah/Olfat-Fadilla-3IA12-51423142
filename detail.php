<?php
require_once 'config.php';

header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $shoe = getShoeById($id);
    
    if ($shoe) {
        $shoe['purchase_date_formatted'] = date('d F Y', strtotime($shoe['purchase_date']));
        $shoe['price_formatted'] = formatRupiah($shoe['price']);
        
        echo json_encode([
            'success' => true,
            'shoe' => $shoe
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Sepatu tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'ID tidak valid'
    ]);
}
?>