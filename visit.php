<?php
include 'auth.php';
requireRole(['admin', 'doctor', 'reception']);
include 'db.php';

$message = "";

if (isset($_POST['submit'])) {

    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $center_id = $_POST['center_id'];
    $visit_date = $_POST['visit_date'];
    $diagnosis = $_POST['diagnosis'];

    $stmt = $conn->prepare("INSERT INTO Visit(patient_id, doctor_id, center_id, visit_date, diagnosis) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $patient_id, $doctor_id, $center_id, $visit_date, $diagnosis);

    if ($stmt->execute()) {
        $message = "Visit Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Visit</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <a href="index.php">← Back to Home</a>
        <a href="logout.php" style="color:#ef4444;font-size:14px;">Logout</a>
    </div>

    <h1>Add Patient Visit</h1>

    <?php
    if($message != ""){
        echo "<div class='success'>$message</div>";
    }
    ?>

    <form method="POST">

        <label>Select Patient</label>

        <select name="patient_id">

            <?php

            $patients = mysqli_query($conn, "SELECT * FROM Patient");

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

            $doctors = mysqli_query($conn, "SELECT * FROM Doctor");

            while($d = mysqli_fetch_assoc($doctors)){

                echo "<option value='".$d['doctor_id']."'>";

                echo $d['name'];

                echo "</option>";
            }

            ?>

        </select>

        <label>Select Health Center</label>

        <select name="center_id">

            <?php

            $centers = mysqli_query($conn, "SELECT * FROM Health_Center");

            while($c = mysqli_fetch_assoc($centers)){

                echo "<option value='".$c['center_id']."'>";

                echo $c['name'];

                echo "</option>";
            }

            ?>

        </select>

        <input type="date" name="visit_date" required>

        <input type="text"
               name="diagnosis"
               placeholder="Enter Diagnosis"
               required>

        <button type="submit" name="submit">
            Add Visit
        </button>

    </form>

</div>

</body>

</html>