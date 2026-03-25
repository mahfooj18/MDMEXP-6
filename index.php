<!DOCTYPE html>
<html>
<head>
    <title>Food Order System</title>
</head>
<body>

<h2>Add Food Item</h2>

<form action="insert.php" method="POST">
    Food Name: <input type="text" name="name" required><br><br>
    Price: <input type="number" name="price" required><br><br>
    <button type="submit">Add Food</button>
</form>

<br>
<a href="display.php">View Food List</a>

</body>
</html>