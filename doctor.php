<?php
include 'auth.php';
requireRole(['doctor']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">HealthConnect</div>
    <div style="display:flex;gap:16px;align-items:center;">
        <span style="color:#94a3b8;font-size:14px;">Welcome, <?php echo htmlspecialchars(getUserName()); ?> (Doctor)</span>
        <a href="logout.php" style="color:#ef4444;font-size:14px;text-decoration:none;">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Doctor Portal</h1>
    <a href="visit.php">Schedule Next Visit</a>
    <a href="treatment.php">Add Treatment</a>
    <a href="history.php">View Patient History</a>
    <a href="appointments.php">View Appointments</a>
</div>

</body>
</html>