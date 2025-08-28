<!DOCTYPE html>
<html>
<head>
    <title>Hotel Payment System</title>
    <style>
        body {
            background-color: #f5f7fa;
            font-family: Arial, sans-serif;
        }
        h1 {
            background-color: #007BFF;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        form {
            background: white;
            padding: 30px;
            margin: auto;
            width: 400px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 12px 10px;
            margin: 10px 0 20px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        .message {
            margin-top: 20px;
            font-size: 18px;
            color: green;
            text-align: center;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body>

<center>
    <h1>Hotel Payment System</h1>
    <form method="POST" action="">
        <label for="name">Name:</label><br>
        <input type="text" name="name" id="name" placeholder="Enter your full name" required><br>

        <label for="amount">Total Amount (₹):</label><br>
        <input type="number" name="amount" id="amount" placeholder="Enter amount to pay" min="1" required><br>

        <label for="payment_method">Payment Method:</label><br>
        <select name="payment_method" id="payment_method" required>
            <option value="">--Select Payment Method--</option>
            <option value="Google Pay">Google Pay</option>
            <option value="PhonePe">PhonePe</option>
            <option value="Paytm">Paytm</option>
            <option value="Credit/Debit Card">Credit/Debit Card</option>
            <option value="Cash">Cash</option>
        </select><br>

        <input type="submit" name="pay" value="Make Payment">
    </form>
</center>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pay'])) {
    // DB connection
    $con = mysqli_connect("localhost", "root", "", "hotel_payment");

    if (!$con) {
        echo '<p class="error">Database connection failed: ' . mysqli_connect_error() . '</p>';
        exit;
    }

    // Sanitize inputs
    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $amount = (int)$_POST['amount'];
    $payment_method = mysqli_real_escape_string($con, $_POST['payment_method']);

    if ($name != "" && $amount > 0 && $payment_method != "") {
        $sql = "INSERT INTO payment (name, amount, payment_method) VALUES ('$name', $amount, '$payment_method')";

        if (mysqli_query($con, $sql)) {
            echo '<p class="message">Payment Successful!<br>Name: ' . htmlspecialchars($name) . '<br>Amount Paid: ₹' . $amount . '<br>Payment Method: ' . htmlspecialchars($payment_method) . '</p>';
        } else {
            echo '<p class="error">Error: ' . mysqli_error($con) . '</p>';
        }
    } else {
        echo '<p class="error">Please fill all the fields correctly.</p>';
    }

    mysqli_close($con);
}
?>

</body>
</html>
