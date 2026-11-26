<?php
session_start();
include 'conn.php';

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $dob = $_POST['dob'];

    $stmt = $conn->prepare("SELECT * FROM visitors WHERE first_name = ? AND dob = ?");
    $stmt->bind_param("ss", $first_name, $dob);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['first_name'] = $user['first_name'];
        header("Location: view.php");
        exit();
    } else {
        $error = "Wrong First Name or Date of Birth!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Log in</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="top-bar">
    <h1 class="logo">VisitorBook</h1>
    <p class="tagline">Connect with your visit history</p>
</div>

<div class="main">
    <div class="left">
        <h2>Welcome back.</h2>
        <p>Log in to see only your own visitor details.<br>
        Your information is private and safe.</p>
    </div>

    <div class="login-card">
        <h3>Log in after Registration</h3>
        <?php if($error != ""){ echo "<p class='error'>$error</p>"; } ?>

        <form method="POST" action="login.php">
            <input type="text" name="first_name" placeholder="Enter First Name" required>
            <input type="date" name="dob" required>
            <p class="hint">Use your Date of Birth as password</p>
            <button type="submit" class="login-btn">Log In</button>
        </form>

        <a href="#" class="forgot">Forgotten password?</a>
        <hr>
        <a href="home.html" class="create-btn">Create New Account</a>
    </div>
</div>

</body>
</html>