<?php
require 'dbconfig.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo "Use POST to update."; exit; }
try {
    $sql = "UPDATE grocery_items SET name=:name, category=:category, price=:price,
            quantity=:quantity, expiration_date=:expiration_date, supplier=:supplier WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $_POST['name'],
        ':category' => $_POST['category'],
        ':price' => (float)$_POST['price'],
        ':quantity' => (int)$_POST['quantity'],
        ':expiration_date' => !empty($_POST['expiration_date']) ? $_POST['expiration_date'] : null,
        ':supplier' => !empty($_POST['supplier']) ? $_POST['supplier'] : null,
        ':id' => (int)$_POST['id']
    ]);
    echo "Updated. Rows affected: " . $stmt->rowCount();
} catch (PDOException $e) {
    echo "Update failed: " . htmlspecialchars($e->getMessage());
}
?>