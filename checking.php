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
$con=mysqli_connect('localhost','root','','check');
if($con->connect_errno){
	echo "Database is not connected";
	die();
}
$sql="SELECT * FROM checking";
$result=mysqli_query($con,$sql);
$result1=mysqli_num_rows($result);
if($result1>0){
	echo '<center>';
	echo '<table class="table">';
	echo '<tr>';
	echo '<th>ROOM NO</th>';
	echo '<th>ROOM TYPE</th>';
	echo '<th>BOOKING DAYS</th>';
	echo '<th>CHECK_IN</th>';
	echo '<th>CHECK_OUT</th>';
	echo '</tr>';
	while($rows=mysqli_fetch_assoc($result)){
		echo '<tr>';
		echo '<td>'.$rows['room_no'].'</td>';
		echo '<td>'.$rows['room_type'].'</td>';
		echo '<td>'.$rows['booking_days'].'</td>';
		echo '<td>'.$rows['check_in'].'</td>';
		echo '<td>'.$rows['check_out'].'</td>';
		echo '</tr>';
	}
	echo '</table>';
	echo '</center>';
}
else{
	echo "NO RECORDS ARE FOUND";
}
?>