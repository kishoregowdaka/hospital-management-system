<?php
include 'auth.php';
requireRole(['admin', 'doctor']);
include 'db.php';

$message = "";

if(isset($_POST['submit'])){

    $visit_id = $_POST['visit_id'];
    $medicine = $_POST['medicine'];
    $dosage = $_POST['dosage'];

    $stmt = $conn->prepare("INSERT INTO Treatment (visit_id, medicine, dosage) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $visit_id, $medicine, $dosage);

    if ($stmt->execute()) {
        $message = "Treatment Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Treatment</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <a href="index.php">← Back to Home</a>
        <a href="logout.php" style="color:#ef4444;font-size:14px;">Logout</a>
    </div>

    <h1>Add Treatment</h1>

    <?php

    if($message != ""){

        echo "<div class='success'>$message</div>";
    }

    ?>

    <form method="POST">

        <label>Select Patient Visit</label>

        <select name="visit_id" required>

            <option value="">
                Select Visit
            </option>

            <?php

            $visits = mysqli_query($conn,

            "SELECT Visit.visit_id,
                    Patient.name,
                    Visit.diagnosis,
                    Visit.visit_date

             FROM Visit

             JOIN Patient
             ON Visit.patient_id = Patient.patient_id");

            while($v = mysqli_fetch_assoc($visits)){

                echo "<option value='".$v['visit_id']."'>";

                echo $v['name'].
                     " - ".
                     $v['diagnosis'].
                     " - ".
                     $v['visit_date'];

                echo "</option>";
            }

            ?>

        </select>

        <input type="text"
               name="medicine"
               placeholder="Enter Medicine"
               required>

        <input type="text"
               name="dosage"
               placeholder="Enter Dosage"
               required>

        <button type="submit" name="submit">

            Add Treatment

        </button>

    </form>

</div>

</body>

</html>