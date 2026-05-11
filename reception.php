<?php
include 'auth.php';
requireRole(['reception']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reception Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">HealthConnect</div>
    <div style="display:flex;gap:16px;align-items:center;">
        <span style="color:#94a3b8;font-size:14px;">Welcome, <?php echo htmlspecialchars(getUserName()); ?> (Reception)</span>
        <a href="logout.php" style="color:#ef4444;font-size:14px;text-decoration:none;">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Reception Portal</h1>
    <a href="register.php">Register Patient</a>
    <a href="appointment.php">Schedule Appointment</a>
    <a href="visit.php">Create Walk-In Visit</a>
    <a href="history.php">Search Patient History</a>
    <a href="appointments.php">View Appointments</a>
</div>

</body>
</html>