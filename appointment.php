<?php
include 'auth.php';
requireRole(['admin', 'reception']);
include 'db.php';

$message = "";

if(isset($_POST['submit'])){

    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];

    $stmt = $conn->prepare("INSERT INTO Appointment (patient_id, doctor_id, appointment_date, status) VALUES (?, ?, ?, 'Pending')");
    $stmt->bind_param("iis", $patient_id, $doctor_id, $appointment_date);

    if ($stmt->execute()) {
        $message = "Appointment Scheduled Successfully";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Schedule Appointment</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <a href="index.php">← Back to Home</a>
        <a href="logout.php" style="color:#ef4444;font-size:14px;">Logout</a>
    </div>

    <h1>Schedule Appointment</h1>

    <?php

    if($message != ""){
        echo "<div class='success'>$message</div>";
    }

    ?>

    <form method="POST">

        <label>Select Patient</label>

        <select name="patient_id">

            <?php

            $patients = mysqli_query($conn,
            "SELECT * FROM Patient");

            while($p = mysqli_fetch_assoc($patients)){

                echo "<option value='".$p['patient_id']."'>";

                echo $p['name'];

                echo "</option>";
            }

            ?>

        </select>

        <label>Select Doctor</label>

        <select name="doctor_id">

            <?php

            $doctors = mysqli_query($conn,
            "SELECT * FROM Doctor");

            while($d = mysqli_fetch_assoc($doctors)){

                echo "<option value='".$d['doctor_id']."'>";

                echo $d['name'];

                echo "</option>";
            }

            ?>

        </select>

        <label>Appointment Date</label>

        <input type="date"
               name="appointment_date"
               required>

        <button type="submit" name="submit">

            Schedule Appointment

        </button>

    </form>

</div>

</body>

</html>