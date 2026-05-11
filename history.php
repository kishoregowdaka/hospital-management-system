<?php
include 'auth.php';
requireRole(['admin', 'doctor', 'reception']);
include 'db.php';
?>

<!DOCTYPE html>
<html>

<head>

    <title>Patient History</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <a href="index.php">← Back to Home</a>
        <a href="logout.php" style="color:#ef4444;font-size:14px;">Logout</a>
    </div>

    <h1>Search Patient History</h1>

    <form method="GET">

        <input type="text"
               name="phone"
               placeholder="Enter Phone Number"
               required>

        <button type="submit">
            Search
        </button>

    </form>

    <?php

    if (isset($_GET['phone'])) {

        $phone = $_GET['phone'];

        $stmt = $conn->prepare("
            SELECT
                p.name AS patient_name,
                p.age,
                p.gender,
                d.name AS doctor_name,
                h.name AS center_name,
                v.visit_date,
                v.diagnosis,
                t.medicine,
                t.dosage
            FROM Visit v
            JOIN Patient p ON v.patient_id = p.patient_id
            JOIN Doctor d ON v.doctor_id = d.doctor_id
            JOIN Health_Center h ON v.center_id = h.center_id
            LEFT JOIN Treatment t ON v.visit_id = t.visit_id
            WHERE p.phone = ?
        ");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<div class='result'>";

            echo "<h3>Patient Details</h3>";

            echo "<b>Patient Name:</b> " . $row['patient_name'] . "<br><br>";

            echo "<b>Age:</b> " . $row['age'] . "<br><br>";

            echo "<b>Gender:</b> " . $row['gender'] . "<br><br>";

            echo "<b>Doctor:</b> " . $row['doctor_name'] . "<br><br>";

            echo "<b>Health Center:</b> " . $row['center_name'] . "<br><br>";

            echo "<b>Visit Date:</b> " . $row['visit_date'] . "<br><br>";

            echo "<b>Diagnosis:</b> " . $row['diagnosis'] . "<br><br>";

            echo "<b>Medicine:</b> " . $row['medicine'] . "<br><br>";

            echo "<b>Dosage:</b> " . $row['dosage'] . "<br><br>";

            echo "</div>";
        }
    }

    ?>

</div>

</body>

</html>