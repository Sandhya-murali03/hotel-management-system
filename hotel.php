<html>
    <head>
        <title>
            hotelstaff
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
			#two{
                border: 1px solid black;
                 display: inline-block;
				 margin-right: 15px;
            }
            .two{
                background-color: black;
                color: white;
                font-family: Verdana, Geneva, Tahoma, sans-serif;
                padding: 10px;
            }
			#three{
                border: 1px solid black;
                 display: inline-block;
				 margin-right: 15px;
            }
            .three{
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
	<body style="background-color: rgb(205, 201, 201);">
        <center>
        <h1>HOTEL STAFF DASHBOARD</h1>
		<div id='one'>
		<h3>Name: Alice</h3>
		<h3>ID: 102</h3>
		<h3>Phone number: 2147483647</h3>
		<div class="one"><p>STAFF 1</p></div>
		</div>
		<div id='two'>
		<h3>Name: Bob</h3>
		<h3>ID: 103</h3>
		<h3>Phone number: 2147483648</h3>
		<div class="two"><p>STAFF 2</p></div>
		</div>
		<div id='three'>
		<h3>Name: Emma</h3>
		<h3>ID: 104</h3>
		<h3>Phone number: 2147483649</h3>
		<div class="three"><p>STAFF 3</p></div>
		</div>
		<h2>Pease Secure your Hotef Staffs by filling their information as mentioned above</h2>
		<form method="post" action="">
        <table>
            <tr>
                <td>Staff Name: <input type="text" name="staff_name" placeholder=" enter your staff name" label="staff_name" required><br></td>
                </tr>
				<tr>
                <td>Staff ID: <input type="number" name="staff_id" placeholder=" enter your staff id" label="staff_id" required><br></td>
                </tr>
				<tr>
                <td>Staff Phone Number: <input type="text" name="staff_phno" placeholder=" enter your staff phone number" label="staff_phno" required><br></td>
                </tr>
				<tr>
		<center>
            <td><br> 
            <input class='good' type="submit" name="submit" label="Submit" value="submit" required>
        </td></tr>
    </table>
        </center>
		</body>
		<?php
		$con=mysqli_connect('localhost','root','','staff');
if($con->connect_errno){
	echo "Database is not connected";
	die();
}
if(isset($_POST['submit']))
		{
			$staff_name=$_POST['staff_name'];
			$staff_id = $_POST['staff_id'];
			$staff_phno=$_POST['staff_phno'];
			
			if($staff_name!="" &&$staff_id!="" &&$staff_phno!="")
			{
				$sql="INSERT INTO hotelstaff(staff_name,staff_id,staff_phno) VALUES('$staff_name',$staff_id,'$staff_phno')";
					if($con->query($sql))
					{
						echo "<center>";
						echo "<h2><a href='hotelstaff.php'>VIEW STORED DETAILS</a></h2>";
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
		<br>
		<hr>
		<center>
		<p>CLICK HERE TO MOVE TO NEXT PAGE!!</p>
	<a href="http://localhost/sandy/check.php"> next page
			</a>
			</center>
		</html>
		