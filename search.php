<?php
include 'db.php';

$query = $_GET['query'];

$sql = "SELECT * FROM foods WHERE name LIKE '%$query%'";
$result = $conn->query($sql);

echo "<table border='1'>
<tr><th>ID</th><th>Name</th><th>Price</th></tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['name']."</td>
    <td>".$row['price']."</td>
    </tr>";
}

echo "</table>";
?>