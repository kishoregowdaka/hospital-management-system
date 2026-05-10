<?php
include 'db.php';

$message = "";

if(isset($_POST['submit'])){

    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];

    $sql = "INSERT INTO Appointment
            (patient_id, doctor_id, appointment_date, status)

            VALUES
            ('$patient_id',
             '$doctor_id',
             '$appointment_date',
             'Pending')";

    if(mysqli_query($conn, $sql)){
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

    <a href="index.php">
        ← Back to Home
    </a>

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