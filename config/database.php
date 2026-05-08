<?php
class Database {
    // set variable untuk koneksi, mempermudah melihat code
    private $host = "localhost";
    private $db_name = "retail_inventory";
    private $username = "root";
    private $password = "";
    public $koneksi;

    public function getConnection() {
        $this->koneksi = null; //atur null

        try {
            // koneksikan ke database
            $this->koneksi = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            // atur err mode dan lempar exeption kalau error
            $this->koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $error) {
            echo "Connection error: " . $error->getMessage();
        }
        return $this->koneksi;
    }
}
?>
