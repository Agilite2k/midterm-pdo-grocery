<?php
require 'dbconfig.php';
if (!isset($_GET['id'])) { echo "No id provided. Example: delete.php?id=3"; exit; }
$id = (int)$_GET['id'];
try {
    $stmt = $pdo->prepare("DELETE FROM grocery_items WHERE id = :id");
    $stmt->execute([':id' => $id]);
    echo $stmt->rowCount() > 0 ? "Record with id {$id} deleted." : "No record found with id {$id}.";
} catch (PDOException $e) {
    echo "Delete failed: " . htmlspecialchars($e->getMessage());
}
?>