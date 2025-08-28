<html>
    <head>
        <title>room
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
    </head>
    <body style="background-color: rgb(194, 191, 191);">
        <center>
        <h1>REGISTER FOR BOOKING</h1>
		<form method="post" action="room.php">
        <table>
            <tr>
                <td>NAME: <input type="text" name="name" placeholder=" enter your text" label="name" required><br></td>
                </tr>
                <tr>
                    <td>AGE: <input type="number" name="age" placeholder=" enter your age" label="age" required><br></td>
                    </tr>
					<tr>
                <td>AADHAR NUMBER: <input type="number" name="aadhar_no" placeholder=" enter your aadhar number" label="aadhar_no" required><br></td>
                </tr>
				 <tr>
                    <td>PAN NUMBER: <input type="text" name="pan_no" placeholder=" enter your pan number" label="pan_no" required><br></td>
                    </tr>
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
		<center>
            <td><br> 
            <input class='good' type="submit" name="submit" label="Submit" value="submit" required>
        </td></tr>
    </table>
        </center>
<?php
$con=mysqli_connect('localhost','root','','room');
if($con->connect_errno){
	echo "Data is not connected";
	die();
}
if(isset($_POST['submit']))
		{
			$name=$_POST['name'];
			$age=$_POST['age'];
			$aadhar_no=$_POST['aadhar_no'];
			$pan_no=$_POST['pan_no'];
			$room_no=$_POST['room_no'];
			$room_type = ($_POST['room_type'] === "AC" || $_POST['room_type'] === "NON AC") ? $_POST['room_type'] : "AC";

			$booking_days=$_POST['booking_days'];
			if($name!="" &&$age!="" && $aadhar_no!="" && $pan_no!="" && $room_no!="" && $room_type!="" && $booking_days!="")
			{
				$sql="INSERT INTO roombooking(name,age,aadhar_no,pan_no,room_no,room_type,booking_days) VALUES('$name',$age,$aadhar_no,'$pan_no',$room_no,'$room_type',$booking_days)";
					if($con->query($sql))
					{
						echo "<center>";
						echo "<h2><a href='roombook.php'>VIEW STORED DETAILS</a></h2>";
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
	<hr>
	<br>
	<p>CLICK HERE TO MOVE TO NEXT PAGE!!</p>
	<a href="http://localhost/sandy/hotel.php">next page
			</a>
			</center>
    </body>
</html>