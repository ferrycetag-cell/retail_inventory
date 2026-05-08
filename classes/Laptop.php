<?php
require_once 'Product.php';

// type product nya laptop
class Laptop extends Product {
    public function __construct($db) {
        parent::__construct($db);
        $this->type = "Laptop";
    }
}
?>
