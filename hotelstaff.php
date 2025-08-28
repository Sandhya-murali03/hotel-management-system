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
$con=mysqli_connect('localhost','root','','staff');
if(!$con)
{
    die("connection error".mysqli_connect_error());
}
$result="SELECT * FROM hotelstaff";
$result1=mysqli_query($con,$result);
#print_r($result1);
$row=mysqli_num_rows($result1); #displays number of rows
if($row>0){
	echo '<center>';
	echo '<table class="table">';
	echo '<tr>';
	echo '<th>Staff_Name</th>';
	echo '<th>Staff_id</th>';
	echo '<th>Staff_Phone</th>';
	echo '</tr>';
	#echo $row.'   '."Record found";
	#$rows=mysqli_fetch_assoc($result1); prints only one row
	while($rows=mysqli_fetch_assoc($result1)){
		echo '<tr>'; #prints data one by one
	echo '<td>'.$rows['staff_name'].'</td>';
	echo '<td>'.$rows['staff_id'].'</td>';
	echo '<td>'.$rows['staff_phno'].'</td>';
		echo '</tr>';
	}
	echo '</table>';
	echo '</center>';
}
else{
	echo "Record not found";
}
?>