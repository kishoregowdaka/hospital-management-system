<?php
include 'auth.php';
requireRole(['admin', 'doctor', 'reception']);
include 'db.php';

$status_filter = "";

if (isset($_GET['status'])) {
    $status_filter = $_GET['status'];
}

$sql = "
    SELECT
        Appointment.appointment_id,
        Patient.name AS patient_name,
        Doctor.name AS doctor_name,
        Appointment.appointment_date,
        Appointment.status
    FROM Appointment
    JOIN Patient ON Appointment.patient_id = Patient.patient_id
    JOIN Doctor ON Appointment.doctor_id = Doctor.doctor_id
";

if ($status_filter != "") {
    $sql .= " WHERE Appointment.status = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $status_filter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Appointments</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <a href="index.php">← Back to Home</a>
        <a href="logout.php" style="color:#ef4444;font-size:14px;">Logout</a>
    </div>

    <h1>Appointments</h1>

    <div class="filter-buttons">

        <a href="appointments.php">
            All
        </a>

        <a href="appointments.php?status=Pending">
            Pending
        </a>

        <a href="appointments.php?status=Approved">
            Approved
        </a>

        <a href="appointments.php?status=Completed">
            Completed
        </a>

        <a href="appointments.php?status=Cancelled">
            Cancelled
        </a>

    </div>

    <?php

    while($row = mysqli_fetch_assoc($result)){

        echo "<div class='appointment-card'>";

        echo "<h3>".$row['patient_name']."</h3>";

        echo "<p><b>Doctor:</b> ".
             $row['doctor_name']."</p>";

        echo "<p><b>Date:</b> ".
             $row['appointment_date']."</p>";

        echo "<p><b>Status:</b> ";

        if($row['status'] == 'Completed'){

            echo "<span class='completed'>Completed</span>";
        }

        else if($row['status'] == 'Pending'){

            echo "<span class='pending'>Pending</span>";
        }

        else{

            echo "<span class='approved'>Approved</span>";
        }

        echo "</p>";

        echo "</div>";
    }

    ?>

</div>

</body>

</html>