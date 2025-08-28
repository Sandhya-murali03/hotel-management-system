<style>
.table,tr,th,td{
	table, th, td {
  border: 1px solid black;
  border-radius: 10px;
	background-color: aqua;
	padding: 20px;
}
.table,th{
	background-color: rgb(187, 238, 187);
}
.table,td{
	background-color: rgb(187, 238, 238);
}
</style>
<?php
$con=mysqli_connect('localhost','root','','bill');
if(!$con)
{
    die("connection error".mysqli_connect_error());
}
$result="SELECT * FROM billing";
$result1=mysqli_query($con,$result);
#print_r($result1);
$row=mysqli_num_rows($result1); #displays number of rows
if($row>0){
	echo '<center>';
	echo '<table class="table">';
	echo '<tr>';
	echo '<th>Name</th>';
	echo '<th>Room_type</th>';
	echo '<th>Food_cost</th>';
	echo '<th>Booking_Days</th>';
	echo '<th>Total</th>';
	echo '</tr>';
	#echo $row.'   '."Record found";
	#$rows=mysqli_fetch_assoc($result1); prints only one row
	while($rows=mysqli_fetch_assoc($result1)){
		echo '<tr>'; #prints data one by one
	echo '<td>'.$rows['name'].'</td>';
	echo '<td>'.$rows['room_type'].'</td>';
	echo '<td>'.$rows['food_cost'].'</td>';
	echo '<td>'.$rows['booking_days'].'</td>';
	echo '<td>'.$rows['total'].'</td>';
		echo '</tr>';
	}
	echo '</table>';
	echo '</center>';
}
else{
	echo "Record not found";
}
?>