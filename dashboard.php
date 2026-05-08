<?php
require_once 'config/database.php';
require_once 'classes/Product.php';
require_once 'classes/Transaction.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);
$transaction = new Transaction($db);

$allProducts = $product->getAllProducts();
$num = $allProducts->rowCount();

$total_products = $num;
$total_transactions = $transaction->getTotalTransactions();

$low_stock_products = [];
$products_data = [];

while ($row = $allProducts->fetch(PDO::FETCH_ASSOC)) {
    $products_data[] = $row;
    if ($row['stock'] < 5) {
        $low_stock_products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Retail Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Inventory Management System</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_product.php">Tambah Produk</a>
            <a href="transaction.php">Transaksi</a>
        </nav>
    </header>

    <?php if(!empty($low_stock_products)): ?>
        <div class="alert">
            <strong>Stok Menipis!</strong> Beberapa produk memiliki stok kurang dari 5.
            <ul>
                <?php foreach($low_stock_products as $lsp): ?>
                    <li><?php echo $lsp['name']; ?> (Sisa stok: <?php echo $lsp['stock']; ?>)</li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Produk</h3>
            <div class="value"><?php echo $total_products; ?></div>
        </div>
        <div class="card">
            <h3>Total Transaksi</h3>
            <div class="value"><?php echo $total_transactions; ?></div>
        </div>
        <div class="card">
            <h3>Produk Stok Menipis</h3>
            <div class="value"><?php echo count($low_stock_products); ?></div>
        </div>
    </div>

    <h2>Daftar Produk</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Jenis</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if($num > 0): ?>
                <?php foreach($products_data as $row): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['stock']; ?></td>
                        <td>
                            <?php if($row['stock'] < 5): ?>
                                <span class="badge badge-danger">Menipis</span>
                            <?php else: ?>
                                <span class="badge badge-success">Aman</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="update_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm">Edit</a>
                            <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data produk.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
