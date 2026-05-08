<?php
require_once 'config/database.php';
require_once 'classes/Laptop.php';
require_once 'classes/Smartphone.php';

$database = new Database();
$db = $database->getConnection();

$message = '';
$alertClass = '';

// jika form submit dengan type post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $product;

    if ($type == 'Laptop') {
        $product = new Laptop($db);
    } else if ($type == 'Smartphone') {
        $product = new Smartphone($db);
    } else {
        $product = new Product($db);
        $product->type = $type;
    }

    // set body product
    $product->name = $_POST['name'];
    $product->price = $_POST['price'];
    $product->stock = $_POST['stock'];

    try {
        if ($product->addProduct()) {
            $message = "Produk berhasil ditambahkan.";
            $alertClass = "alert-success";
        } else {
            $message = "Gagal menambahkan produk.";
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
    <title>Tambah Produk - Retail Inventory</title>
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
        <h2>Tambah Produk Baru</h2>
        
        <?php if($message): ?>
            <div class="alert <?php echo $alertClass; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
            <div class="form-group">
                <label for="name">Nama Produk:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="type">Jenis Produk:</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="Laptop">Laptop</option>
                    <option value="Smartphone">Smartphone</option>
                    <option value="Aksesoris">Aksesoris</option>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Harga:</label>
                <input type="number" id="price" name="price" class="form-control" min="0" required>
            </div>

            <div class="form-group">
                <label for="stock">Stok Awal:</label>
                <input type="number" id="stock" name="stock" class="form-control" min="0" required>
            </div>

            <button type="submit" class="btn">Simpan Produk</button>
            <a href="dashboard.php" class="btn" style="background-color: #64748b;">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
