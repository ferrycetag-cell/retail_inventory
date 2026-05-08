<?php
require_once 'config/database.php';
require_once 'classes/Product.php';
require_once 'classes/Transaction.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);
$transaction = new Transaction($db);

$stmt_products = $product->getAllProducts();

$message = '';
$alertClass = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $product->id = $product_id;

    try {
        if ($product->reduceStock($quantity)) {
            if ($transaction->createTransaction($product_id, $quantity)) {
                $message = "Transaksi berhasil. Stok telah dikurangi.";
                $alertClass = "alert-success";
            } else {
                $message = "Stok berhasil dikurangi tetapi gagal mencatat histori transaksi.";
                $alertClass = "alert";
            }
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $alertClass = "alert";
    }
}

$stmt_history = $transaction->getTransactionHistory();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Retail Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Retail Inventory Management System</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_product.php">Tambah Produk</a>
            <a href="transaction.php">Transaksi</a>
        </nav>
    </header>

    <div class="form-container" style="margin-bottom: 30px;">
        <h2>Buat Transaksi Pengeluaran</h2>
        
        <?php if($message): ?>
            <div class="alert <?php echo $alertClass; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <div class="form-group">
                <label for="product_id">Pilih Produk:</label>
                <select id="product_id" name="product_id" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php while ($row = $stmt_products->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?php echo $row['id']; ?>">
                            <?php echo $row['name']; ?> (Stok: <?php echo $row['stock']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah Keluar:</label>
                <input type="number" id="quantity" name="quantity" class="form-control" min="1" required>
            </div>

            <button type="submit" class="btn">Proses Transaksi</button>
        </form>
    </div>

    <h2>Histori Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Nama Produk</th>
                <th>Jumlah Keluar</th>
                <th>Waktu Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if($stmt_history->rowCount() > 0): ?>
                <?php while ($row = $stmt_history->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['product_name'] ? $row['product_name'] : '<span style="color:#dc2626;">(Produk telah dihapus)</span>'; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Tidak ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
