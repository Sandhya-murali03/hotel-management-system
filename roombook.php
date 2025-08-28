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
$con=mysqli_connect('localhost','root','','room');
if($con->connect_errno){
echo "Database is not connected";
die();
}
$sql="SELECT * FROM roombooking";
$result=mysqli_query($con,$sql);
$result1=mysqli_num_rows($result);
if($result1>0){
	echo '<table class="table">';
	echo "<tr>";
	echo "<th>Name</th>";
	echo "<th>Age</th>";
	echo "<th>Aadhar No</th>";
	echo "<th>PAN no</th>";
	echo "<th>Room no</th>";
	echo "<th>Room Type</th>";
	echo "<th>Booking Days</th>";
	echo "</tr>";
	while($rows=mysqli_fetch_assoc($result)){
		echo '<tr>'; #prints data one by one
		echo '<td>'.$rows['name'].'</td>';
		echo '<td>'.$rows['age'].'</td>';
		echo '<td>'.$rows['aadhar_no'].'</td>';
		echo '<td>'.$rows['pan_no'].'</td>';
		echo '<td>'.$rows['room_no'].'</td>';
		echo '<td>'.$rows['room_type'].'</td>';
		echo '<td>'.$rows['booking_days'].'</td>';
		echo '</tr>';
	}
	echo '</table>';
	echo '</center>';
}
else{
	echo "Record not found";
}

?>