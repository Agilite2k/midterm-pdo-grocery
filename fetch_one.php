<?php
require 'dbconfig.php';
try {
    $stmt = $pdo->prepare("SELECT * FROM grocery_items WHERE id = :id");
    $id = 2;
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    echo "<h2>Single Grocery Item (fetch)</h2><pre>";
    print_r($row);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Query failed: " . htmlspecialchars($e->getMessage());
}
?>