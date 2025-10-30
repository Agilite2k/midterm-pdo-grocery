<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Grocery Item</title></head>
<body>
  <h2>Add Grocery Item</h2>
  <form method="post" action="insert.php">
    <label>Name: <input name="name" required></label><br>
    <label>Category: <input name="category" required></label><br>
    <label>Price: <input name="price" type="number" step="0.01" required></label><br>
    <label>Quantity: <input name="quantity" type="number" required></label><br>
    <label>Expiration Date: <input name="expiration_date" type="date"></label><br>
    <label>Supplier: <input name="supplier"></label><br>
    <button type="submit">Add</button>
  </form>
</body>
</html>