<?php
include 'auth.php';
requireRole(['admin']);
include 'db.php';

$message = "";
$error = "";

// Add doctor
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO doctor (name, specialization, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $specialization, $phone);
    if ($stmt->execute()) {
        $message = "Doctor added successfully.";
    } else {
        $error = "Failed to add doctor.";
    }
}

// Delete doctor
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM doctor WHERE doctor_id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "Doctor removed successfully.";
    } else {
        $error = "Cannot delete doctor with existing records.";
    }
}

$doctors = mysqli_query($conn, "SELECT * FROM doctor ORDER BY doctor_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">HealthConnect</div>
    <div style="display:flex;gap:16px;align-items:center;">
        <span style="color:#94a3b8;font-size:14px;">Admin: <?php echo htmlspecialchars(getUserName()); ?></span>
        <a href="logout.php" style="color:#ef4444;font-size:14px;text-decoration:none;">Logout</a>
    </div>
</div>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <a href="admin.php">← Back to Admin Portal</a>
    </div>

    <h1>Manage Doctors</h1>

    <?php if ($message != "") { echo "<div class='success'>$message</div>"; } ?>
    <?php if ($error != "") { echo "<div class='error'>$error</div>"; } ?>

    <h2 style="margin-top:30px;">Add New Doctor</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Doctor Name" required>
        <input type="text" name="specialization" placeholder="Specialization" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <button type="submit" name="add">Add Doctor</button>
    </form>

    <h2 style="margin-top:30px;">All Doctors</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Specialization</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($d = mysqli_fetch_assoc($doctors)) { ?>
            <tr>
                <td><?php echo $d['doctor_id']; ?></td>
                <td><?php echo htmlspecialchars($d['name']); ?></td>
                <td><?php echo htmlspecialchars($d['specialization']); ?></td>
                <td><?php echo htmlspecialchars($d['phone']); ?></td>
                <td>
                    <a href="?delete=<?php echo $d['doctor_id']; ?>" onclick="return confirm('Delete this doctor?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
