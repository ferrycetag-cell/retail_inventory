<?php
require_once 'config/database.php';
require_once 'classes/Product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

$message = '';
$alertClass = '';

// jika id ada di url
if(isset($_GET['id'])) {
    $product->id = $_GET['id'];
    $product->getProductById();
}

// jika di submit post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product->id = $_POST['id'];
    $product->name = $_POST['name'];
    $product->price = $_POST['price'];
    $product->stock = $_POST['stock'];

    try {
        if ($product->updateProduct()) {
            $message = "Produk berhasil diupdate.";
            $alertClass = "alert-success";
        } else {
            $message = "Gagal mengupdate produk.";
            $alertClass = "alert";
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $alertClass = "alert";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Produk - Retail Inventory</title>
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

    <div class="form-container">
        <h2>Update Produk</h2>
        
        <?php if($message): ?>
            <div class="alert <?php echo $alertClass; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id=" . $product->id);?>" method="post">
            <input type="hidden" name="id" value="<?php echo $product->id; ?>">
            
            <div class="form-group">
                <label for="name">Nama Produk:</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo $product->name; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="type">Jenis Produk:</label>
                <input type="text" id="type" name="type" class="form-control" value="<?php echo $product->type; ?>" disabled>
            </div>

            <div class="form-group">
                <label for="price">Harga:</label>
                <input type="number" id="price" name="price" class="form-control" min="0" value="<?php echo $product->price; ?>" required>
            </div>

            <div class="form-group">
                <label for="stock">Stok:</label>
                <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?php echo $product->stock; ?>" required>
            </div>

            <button type="submit" class="btn">Update Produk</button>
            <a href="dashboard.php" class="btn" style="background-color: #64748b;">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
