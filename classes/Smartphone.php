<?php
require_once 'Product.php';

// type product nya laptop
class Smartphone extends Product {
    public function __construct($db) {
        parent::__construct($db);
        $this->type = "Smartphone";
    }
}
?>
