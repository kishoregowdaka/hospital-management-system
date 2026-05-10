<?php
include 'db.php';

$message = "";

if(isset($_POST['submit'])){

    $visit_id = $_POST['visit_id'];
    $medicine = $_POST['medicine'];
    $dosage = $_POST['dosage'];

    $sql = "INSERT INTO Treatment
            (visit_id, medicine, dosage)

            VALUES
            ('$visit_id',
             '$medicine',
             '$dosage')";

    if(mysqli_query($conn, $sql)){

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

    <a href="index.php">
        ← Back to Home
    </a>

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