<?php include 'db.php'; ?>

<h2>Food List</h2>

<input type="text" id="search" placeholder="Search food..." onkeyup="searchFood()">

<div id="result">

<table border="1">
<tr>
<th>ID</th><th>Name</th><th>Price</th><th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM foods");

while($row = $result->fetch_assoc()) {
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['price']; ?></td>
<td>
<a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>

<script>
function searchFood() {
    var input = document.getElementById("search").value;

    var xhr = new XMLHttpRequest();
    xhr.open("GET", "search.php?query=" + input, true);

    xhr.onload = function() {
        document.getElementById("result").innerHTML = this.responseText;
    }

    xhr.send();
}
</script>