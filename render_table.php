<?php
require 'dbconfig.php';
try {
    $stmt = $pdo->query("SELECT id, name, category, price, quantity, expiration_date, supplier FROM grocery_items ORDER BY id");
    $rows = $stmt->fetchAll();
    echo "<h2>Grocery Items Table</h2><table border='1' cellpadding='6' cellspacing='0'>";
    echo "<thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Quantity</th><th>Expiration Date</th><th>Supplier</th></tr></thead><tbody>";
    foreach ($rows as $r) {
        echo "<tr><td>".htmlspecialchars($r['id'])."</td><td>".htmlspecialchars($r['name'])."</td><td>".htmlspecialchars($r['category'])."</td><td>".htmlspecialchars(number_format($r['price'],2))."</td><td>".htmlspecialchars($r['quantity'])."</td><td>".htmlspecialchars($r['expiration_date'])."</td><td>".htmlspecialchars($r['supplier'])."</td></tr>";
    }
    echo "</tbody></table>";
} catch (PDOException $e) {
    echo "Query failed: " . htmlspecialchars($e->getMessage());
}
?>