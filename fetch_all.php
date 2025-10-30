<?php
require 'dbconfig.php';
try {
    $stmt = $pdo->query("SELECT * FROM grocery_items ORDER BY id ASC");
    $rows = $stmt->fetchAll();
    echo "<h2>All Grocery Items (fetchAll)</h2><pre>";
    print_r($rows);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Query failed: " . htmlspecialchars($e->getMessage());
}
?>