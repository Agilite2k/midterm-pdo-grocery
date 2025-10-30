<?php
require 'dbconfig.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { die("Provide an id: update_form.php?id=2"); }
$stmt = $pdo->prepare("SELECT * FROM grocery_items WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();
if (!$item) { die("Item not found."); }
?>
<!doctype html>
<html><body>
  <h2>Update Item #<?=htmlspecialchars($id)?></h2>
  <form method="post" action="update.php">
    <input type="hidden" name="id" value="<?=htmlspecialchars($id)?>">
    <label>Name: <input name="name" value="<?=htmlspecialchars($item['name'])?>"></label><br>
    <label>Category: <input name="category" value="<?=htmlspecialchars($item['category'])?>"></label><br>
    <label>Price: <input name="price" type="number" step="0.01" value="<?=htmlspecialchars($item['price'])?>"></label><br>
    <label>Quantity: <input name="quantity" type="number" value="<?=htmlspecialchars($item['quantity'])?>"></label><br>
    <label>Expiration Date: <input name="expiration_date" type="date" value="<?=htmlspecialchars($item['expiration_date'])?>"></label><br>
    <label>Supplier: <input name="supplier" value="<?=htmlspecialchars($item['supplier'])?>"></label><br>
    <button type="submit">Update</button>
  </form>
</body></html>