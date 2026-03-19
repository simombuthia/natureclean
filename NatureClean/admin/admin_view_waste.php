<?php
include("../config/db.php");

$query = "SELECT * FROM waste_records";
$result = mysqli_query($conn,$query);
?>

<h2>All Waste Records</h2>

<table border="1">
<tr>
<th>ID</th>
<th>User ID</th>
<th>Waste Type</th>
<th>Quantity</th>
<th>Location</th>
<th>Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo $row['waste_type']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>

<?php } ?>

</table>