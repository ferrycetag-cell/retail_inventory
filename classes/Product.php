<?php
class Product {
    protected $koneksi;
    protected $table_name = "products";

    public $id, $name, $type, $price, $stock, $created_at;

    public function __construct($db) {
        $this->koneksi = $db;
    }

    public function addProduct() {
        // check data masuk
        if ($this->stock < 0) throw new Exception("Stock tidak boleh negatif");
        if ($this->price < 0) throw new Exception("Harga tidak boleh negatif");
        if (empty(trim($this->name))) throw new Exception("Nama produk wajib diisi");

        // set variable query
        $query = "INSERT INTO " . $this->table_name . " SET name=:name, type=:type, price=:price, stock=:stock";
        // set statement add product
        $stateAddProduct = $this->koneksi->prepare($query);
        
        // set data add product
        $stateAddProduct->bindParam(":name", $this->name);
        $stateAddProduct->bindParam(":type", $this->type);
        $stateAddProduct->bindParam(":price", $this->price);
        $stateAddProduct->bindParam(":stock", $this->stock);

        // jika berhasil di eksekusi maka true
        if($stateAddProduct->execute()) {
            return true;
        }
        return false;
    }

    public function getAllProducts() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stateGetAllProduct = $this->koneksi->prepare($query);
        $stateGetAllProduct->execute();
        return $stateGetAllProduct;
    }

    public function getProductById() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stateGetOneProductById = $this->koneksi->prepare($query);
        $stateGetOneProductById->bindParam(1, $this->id);
        $stateGetOneProductById->execute();
        $row = $stateGetOneProductById->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->name = $row['name'];
            $this->type = $row['type'];
            $this->price = $row['price'];
            $this->stock = $row['stock'];
            return true;
        }
        return false;
    }

    public function updateProduct() {
        if ($this->stock < 0) throw new Exception("Stock tidak boleh negatif");
        if ($this->price < 0) throw new Exception("Harga tidak boleh negatif");
        if (empty(trim($this->name))) throw new Exception("Nama produk wajib diisi");

        $query = "UPDATE " . $this->table_name . " SET name = :name, price = :price, stock = :stock WHERE id = :id";
        $stateUpdateProduct = $this->koneksi->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));

        $stateUpdateProduct->bindParam(':name', $this->name);
        $stateUpdateProduct->bindParam(':price', $this->price);
        $stateUpdateProduct->bindParam(':stock', $this->stock);
        $stateUpdateProduct->bindParam(':id', $this->id);

        // jika berhasil true
        return $stateUpdateProduct->execute() ? true : false;
    }

    public function deleteProduct() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stateDeleteProduct = $this->koneksi->prepare($query);
        $stateDeleteProduct->bindParam(1, $this->id);

        // jika berhasil maka true
        return $stateDeleteProduct->execute() ? true : false;
    }

    public function checkStock() {
        $query = "SELECT stock FROM " . $this->table_name . " WHERE id = ?";
        $stateCheckStock = $this->koneksi->prepare($query);
        $stateCheckStock->bindParam(1, $this->id);
        $stateCheckStock->execute();
        $row = $stateCheckStock->fetch(PDO::FETCH_ASSOC);

        // jika berhasil maka return stock
        return $row ? $row["stock"] : false;
    }

    public function reduceStock($qty) {
        // 
        if ($qty <= 0) throw new Exception("Jumlah transaksi tidak valid!");

        //ambil stock product 
        $current_stock = $this->checkStock();
        // checkt data stock
        if ($current_stock === false) throw new Exception("Produk tidak ditemukan");
        if ($qty > $current_stock) throw new Exception("Stock tidak cukup");

        // stock dikurang jumlah barang yang dibeli
        $new_stock = $current_stock - $qty;

        $query = "UPDATE " . $this->table_name . " SET stock = :stock WHERE id = :id";
        $stateReduceStock = $this->koneksi->prepare($query);
        $stateReduceStock->bindParam(':stock', $new_stock);
        $stateReduceStock->bindParam(':id', $this->id);

        // jika berhasil maka true
        return $stateReduceStock->execute() ? true : false;    
    }
}
?>
