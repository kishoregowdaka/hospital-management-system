<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Healthcare Record Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">HealthConnect</div>
    <div>
        <?php if (isLoggedIn()): ?>
            <span style="color:#94a3b8;margin-right:16px;font-size:14px;">
                Welcome, <?php echo htmlspecialchars(getUserName()); ?> (<?php echo ucfirst(getUserRole()); ?>)
            </span>
            <a href="logout.php" style="color:#ef4444;text-decoration:none;font-size:14px;">Logout</a>
        <?php else: ?>
            <a href="login.php" style="color:#4ade80;text-decoration:none;font-size:14px;">Login</a>
        <?php endif; ?>
    </div>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
<div style="background:#ef4444;color:white;padding:12px 8%;text-align:center;font-size:14px;">
    Access Denied: You do not have permission to view that page.
</div>
<?php endif; ?>

<section class="hero">
    <div class="hero-text">
        <h1>Healthcare Record Management</h1>
        <p>
            A centralized healthcare platform designed
            to manage patient records, appointments,
            diagnosis history, treatments, and hospital
            workflows with role-based operational access.
        </p>

        <div class="button-group">
            <?php if (!isLoggedIn()): ?>
                <a href="login.php">Login to Portal</a>
            <?php else: ?>
                <?php $role = getUserRole(); ?>
                <?php if ($role === 'admin'): ?>
                    <a href="admin.php">Admin Portal</a>
                    <a href="appointments.php">View Appointments</a>
                <?php elseif ($role === 'doctor'): ?>
                    <a href="doctor.php">Doctor Portal</a>
                    <a href="appointments.php">View Appointments</a>
                <?php elseif ($role === 'reception'): ?>
                    <a href="reception.php">Reception Portal</a>
                    <a href="appointments.php">View Appointments</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1587351021759-3e566b6af7cc?q=80&w=1200&auto=format&fit=crop">
    </div>
</section>

<section class="info-section">
    <h2>System Features</h2>
    <div class="cards">
        <div class="card">
            <h3>Role Based Access</h3>
            <p>Separate operational views are provided for admin, doctors, and reception staff.</p>
        </div>
        <div class="card">
            <h3>Walk-In & Appointment Support</h3>
            <p>The system supports both direct hospital visits and scheduled appointments.</p>
        </div>
        <div class="card">
            <h3>Centralized Patient Records</h3>
            <p>Diagnosis history, treatments, medicines, and healthcare records are stored in one centralized database.</p>
        </div>
    </div>
</section>

</body>
</html>