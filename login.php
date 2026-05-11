<?php
include 'db.php';
include 'auth.php';

if (isLoggedIn()) {
    $role = getUserRole();
    if ($role === 'admin') {
        header('Location: admin.php');
    } elseif ($role === 'doctor') {
        header('Location: doctor.php');
    } elseif ($role === 'reception') {
        header('Location: reception.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$error = "";

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } elseif ($user['role'] === 'doctor') {
                header('Location: doctor.php');
            } elseif ($user['role'] === 'reception') {
                header('Location: reception.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - HealthConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>HealthConnect Login</h1>

    <?php
    if ($error !== "") {
        echo "<div class='error'>$error</div>";
    }
    ?>

    <form method="POST">
        <input type="text"
               name="username"
               placeholder="Username"
               required
               autofocus>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="submit">
            Login
        </button>
    </form>

    <div style="margin-top: 20px; text-align: center; color: #555; font-size: 14px;">
        <p><strong>Demo Accounts:</strong></p>
        <p>admin / password (Admin)</p>
        <p>drsharma / password (Dr Sharma - General Physician)</p>
        <p>drpriya / password (Dr Priya - Cardiologist)</p>
        <p>drahmed / password (Dr Ahmed - Dermatologist)</p>
        <p>reception / password (Reception)</p>
    </div>
</div>

</body>
</html>
