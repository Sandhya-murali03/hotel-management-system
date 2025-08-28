<html>
    <head>
        <title>checking
        </title>
        <style>
             h1{
                background-color: black;
                color: white;
                padding: 10px;
            }
            table,td,input{
                border-radius: 10px;
                width: 500px;
                height: 50px;
                font-family:system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            }
            .good{
                width: 200px;
                height: 50px;
                background-color: rgb(123, 234, 123);
                border-radius: 10px;
            }
            .good:hover{
                background-color: white;
                color: black;
            }
            a{
                color: inherit;
                text-decoration: none;
            }
			.good1{
                width: 200px;
                height: 50px;
                background-color: rgb(123, 234, 123);
                border-radius: 10px;
            }
            .good1:hover{
                background-color: white;
                color: black;
            }
        </style>
		<body style="background-color: rgb(194, 191, 191);">
        <center>
        <h1>CHECH_IN AND CHECK-OUT</h1>
		<form method="post" action="check.php">
        <table>
            <tr>
					<td>ROOM NO: <input type="number" name="room_no" placeholder=" enter your room number" label="room_no" required><br></td>
					</tr>
      <tr>
	  <td>ROOM TYPE: <input type="text" name="room_type" placeholder=" enter your room type AC/NON AC" label="room_no" required><br></td>
                </tr>
                <tr>
                    <td>Booking DAYS: <input type="number" name="booking_days" placeholder=" enter your booking days" label="booking days" required><br></td>
                    </tr>
					<tr>
					<td>CHECK-IN: <input type="date" name="check_in" placeholder=" enter your room number" label="check_in" required><br></td>
					</tr>
					<tr>
					<td>CHECK-OUT: <input type="date" name="check_out" placeholder=" enter your room number" label="check_out" required><br></td>
					</tr>
					<tr>
		<center>
            <td><br> 
            <input class='good' type="submit" name="submit" label="Submit" value="submit" required>
        </td></tr>
    </table>
        </center>
		<?php
		$con=mysqli_connect('localhost','root','','check');
if($con->connect_errno){
	echo "Database is not connected";
	die();
}
if(isset($_POST['submit']))
		{
			$room_no=$_POST['room_no'];
			$room_type = ($_POST['room_type'] === "AC" || $_POST['room_type'] === "NON AC") ? $_POST['room_type'] : "AC";
			$booking_days=$_POST['booking_days'];
			$check_in=$_POST['check_in'];
			$check_out=$_POST['check_out'];
			if($room_no!="" &&$room_type!="" &&$booking_days!="" && $check_in!="" && $check_out!="")
			{
				$sql="INSERT INTO checking(room_no,room_type,booking_days,check_in,check_out) VALUES($room_no,'$room_type',$booking_days,'$check_in','$check_out')";
					if($con->query($sql))
					{
						echo "<center>";
						echo "<h2><a href='checking.php'>VIEW STORED DETAILS</a></h2>";
						echo "</center>";
					}
					else{
						echo "Insert Data Failed";
					}
			}
			else{
				echo "All the Fields are required";
			}
		}
		else{
			echo "Enter All the data";
		}
		?>
		<center>
		<br>
		<hr>
		<p>CLICK HERE TO MOVE TO NEXT PAGE!!</p>
	<a href="http://localhost/sandy/bill.php">next page
			</a>
        </center>
		</body>
		</html>
		