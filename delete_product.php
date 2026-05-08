<?php
require_once 'config/database.php';
require_once 'classes/Product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

// apakaha ada di url
if(isset($_GET['id'])) {
    $product->id = $_GET['id'];
    
    if($product->deleteProduct()) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Gagal menghapus produk.";
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>
