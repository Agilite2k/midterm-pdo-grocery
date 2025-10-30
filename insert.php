<?php
require 'dbconfig.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "INSERT INTO grocery_items (name, category, price, quantity, expiration_date, supplier)
                VALUES (:name, :category, :price, :quantity, :expiration_date, :supplier)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $_POST['name'],
            ':category' => $_POST['category'],
            ':price' => (float)$_POST['price'],
            ':quantity' => (int)$_POST['quantity'],
            ':expiration_date' => !empty($_POST['expiration_date']) ? $_POST['expiration_date'] : null,
            ':supplier' => !empty($_POST['supplier']) ? $_POST['supplier'] : null
        ]);
        echo "Record inserted. New ID: " . $pdo->lastInsertId();
    } catch (PDOException $e) {
        echo "Insert failed: " . htmlspecialchars($e->getMessage());
    }
} else {
    echo "Please use the form to submit data.";
}
?>