<?php
include 'auth.php';
requireRole(['admin']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">HealthConnect</div>
    <div style="display:flex;gap:16px;align-items:center;">
        <span style="color:#94a3b8;font-size:14px;">Welcome, <?php echo htmlspecialchars(getUserName()); ?> (Admin)</span>
        <a href="logout.php" style="color:#ef4444;font-size:14px;text-decoration:none;">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Admin Portal</h1>
    <a href="register.php">Register Patient</a>
    <a href="appointment.php">Schedule Appointment</a>
    <a href="history.php">Search Patient History</a>
    <a href="appointments.php">View Appointments</a>
    <a href="manage_doctors.php">Manage Doctors</a>
</div>

</body>
</html>