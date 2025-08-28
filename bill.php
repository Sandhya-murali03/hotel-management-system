<html>
    <head>
        <title>billing
        </title>
        <style>
		#one{
                border: 1px solid black;
                 display: inline-block;
				 margin-right: 15px;
            }
            .one{
                background-color: black;
                color: white;
                font-family: Verdana, Geneva, Tahoma, sans-serif;
                padding: 10px;
            }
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
        </style>
		<body style="background-color: rgb(194, 191, 191);">
        <center>
        <h1>BILLING SYSTEM</h1>
		<div id='one'>
		<div class="one"><p>COST DETAILS</p></div>
		<h3>Food Cost: 500 per day</h3>
		<h3>AC room Cost: 1500 per day</h3>
		<h3>NON-AC room Cost: 1000 per day</h3>
		</div>
		<form method="post" action="bill.php">
        <table>
		
            <tr>
					<td>NAME: <input type="text" name="name" placeholder=" enter your name" label="name" required><br></td>
					</tr>
      <tr>
	  <td>ROOM TYPE: <input type="text" name="room_type" placeholder=" enter your room type" label="room_type" required><br></td>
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
		$con=mysqli_connect('localhost','root','','bill');
if($con->connect_errno){
	echo "Database is not connected";
	die();
}
if(isset($_POST['submit']))
		{
			$name=$_POST['name'];
			$room_type = ($_POST['room_type'] === "AC" || $_POST['room_type'] === "NON AC") ? $_POST['room_type'] : "AC";
			$ac_cost=1500;
			$nonac_cost=1000;
			$food_cost=500;
			$booking_days=$_POST['booking_days'];
			if ($room_type=$_POST['room_type']==="AC")
			{
				$total=($food_cost * $booking_days) +($ac_cost * $booking_days);
				echo '<center>';
				echo 'NAME:        '.$name.'<br>';
				echo 'ROOM TYPE:        '.$room_type.'<br>';
				echo 'FOOD COST:        '.$food_cost.'<br>';
				echo 'AC ROOM COST:        '.$ac_cost.'<br>';
				echo '-----------------------'.'<br>';
				echo 'TOTAL: '.$total.'<br>';
				echo '-----------------------'.'<br>';
				echo '</center>';
			}
			else{
				$total=($food_cost * $booking_days) +($nonac_cost * $booking_days);
				echo '<center>';			
				echo 'NAME:        '.$name.'<br>';
				echo 'ROOM TYPE:        '.$room_type.'<br>';
				echo 'FOOD COST:        '.$food_cost.'<br>';
				echo 'AC ROOM COST:        '.$ac_cost.'<br>';
				echo '-----------------------'.'<br>';
				echo 'TOTAL: '.$total.'<br>';
				echo '-----------------------'.'<br>';
				echo '</center>';
			}
			if($name!="" && $room_type!="" && $food_cost!="" && $booking_days!="")
			{
				$sql="INSERT INTO billing(name,room_type,food_cost,booking_days,total) VALUES('$name','$room_type',$food_cost,$booking_days,$total)";
					if($con->query($sql))
					{
						echo "<center>";
						echo "<h2><a href='billing.php'>VIEW STORED DETAILS</a></h2>";
						echo '<hr>';
                        echo '<br>';					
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
	<a href="http://localhost/sandy/payment.php">next page
			</a>
		</center>
		</body>
		</html>