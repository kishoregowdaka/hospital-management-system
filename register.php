<?php
include 'auth.php';
requireRole(['admin', 'reception']);
include 'db.php';

$message = "";
$error = "";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO Patient (name, age, gender, phone, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $name, $age, $gender, $phone, $address);

    try {
        if ($stmt->execute()) {
            $message = "Patient Registered Successfully";
        }
    } catch (mysqli_sql_exception $e) {
        $error = "Invalid patient data. Age must be positive and values must be valid.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Register Patient</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <a href="index.php">← Back to Home</a>
        <a href="logout.php" style="color:#ef4444;font-size:14px;">Logout</a>
    </div>

    <h1>Patient Registration</h1>

    <?php

    if($message != ""){

        echo "<div class='success'>$message</div>";
    }

    if($error != ""){

        echo "<div class='error'>$error</div>";
    }

    ?>

    <form method="POST">

        <input type="text"
               name="name"
               placeholder="Enter Name"
               required>

        <input type="number"
               name="age"
               placeholder="Enter Age"
               required>

        <select name="gender" required>

            <option value="" selected disabled>
                Select Gender
            </option>

            <option value="Male">
                Male
            </option>

            <option value="Female">
                Female
            </option>

            <option value="Other">
                Other
            </option>

        </select>

        <input type="text"
               name="phone"
               placeholder="Enter Phone"
               required>

        <textarea name="address"
                  placeholder="Enter Address"
                  required></textarea>

        <button type="submit" name="submit">

            Register Patient

        </button>

    </form>

</div>

</body>

</html>