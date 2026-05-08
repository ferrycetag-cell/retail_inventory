<?php
class Transaction {
    private $koneksi;
    private $table_name = "transactions";

    public function __construct($db) {
        // integrasikan var koneksi dengan db
        $this->koneksi = $db;
    }

    public function createTransaction($product_id, $quantity) {
        // check quantity
        if ($quantity <= 0) throw new Exception("Quantity harus lebih besar dari 0");

        $query = "INSERT INTO " . $this->table_name . " SET product_id=:product_id, quantity=:quantity";
        // prepare
        $stateCreateTransaction = $this->koneksi->prepare($query);

        // add ke param
        $stateCreateTransaction->bindParam(":product_id", $product_id);
        $stateCreateTransaction->bindParam(":quantity", $quantity);

        return $stateCreateTransaction->execute() ? true : false;
    }

    public function getTransactionHistory() {
        // relasi antara transactions sebagai t dan products sebagai p (DESC)
        $query = "SELECT t.id, t.quantity, t.created_at, p.name as product_name 
                  FROM " . $this->table_name . " t
                  LEFT JOIN products p ON t.product_id = p.id
                  ORDER BY t.created_at DESC";
        // prepare
        $stateTransactionHistory = $this->koneksi->prepare($query);

        // eksekusi
        $stateTransactionHistory->execute();
        return $stateTransactionHistory;
    }

    public function getTotalTransactions() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stateTotalTransaction = $this->koneksi->prepare($query);
        $stateTotalTransaction->execute();
        // row sebagai array ['total' => total]
        $row = $stateTotalTransaction->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>
