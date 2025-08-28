
<html>
    <head>
        <title>
            login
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
            </style>
    </head>
    <body style="background-color: rgb(205, 201, 201);">
        <center>
        <h1>LOGIN TO HOTEL</h1>
        <br>
       
        <br><br>
        <form method="POST" action="log.php">
        <table>
            <tr>
        <td>email: <input type="text" name="email" placeholder=" enter your email" label="EMAIL" required><br></td>
        </tr>
        <tr>
        <td><br>password: <input type="password" name="password" placeholder="enter your password" label="PASSWORD" required></td>
        </tr>
        <tr>
		<td><br> 
            <input class='good' type="submit" name="submit" label="Submit" value="submit" required></td>
			 </tr>
    </table>
    </form>
	<?php
	$con=mysqli_connect('localhost','root','','login');
    if($con->connect_errno){
		echo "Data base is not connected";
		die();
	}
		if(isset($_POST['submit']))
		{
			$email=$_POST['email'];
			$password=$_POST['password'];
			if($email!="" && $password!="")
			{
				$sql="INSERT INTO loginpage (email,password) VALUES ('$email','$password') ";
					if($con->query($sql))
					{
						echo "<h2><a href='loginpage.php'>VIEW STORED DATA </a></h2>";
						echo '<hr>';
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
	<p>CLICK HERE TO MOVE TO NEXT PAGE!!</p>
	<a href="http://localhost/sandy/room.php">
			<button class="good1" type="button">next page</button>
			</a>
        </center>
    </body>
</html>
