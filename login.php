<?php
session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {
    $u = $_POST['user'];
    $p = $_POST['pass'];

   $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? AND password=?");
$stmt->bind_param("ss", $u, $p);
$stmt->execute();
$q = $stmt->get_result();

    if ($q->num_rows > 0) {
        $_SESSION['admin'] = $u;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
<style>
/* Extra login-specific styling */
.login-box {
    width: 350px;
    margin: 120px auto;
}

.password-box {
    position: relative;
}

.password-box span {
    position: absolute;
    right: 10px;
    top: 12px;
    cursor: pointer;
    font-size: 18px;
}
.error {
    color: red;
    text-align: center;
}
</style>
</head>

<body>

<div class="container login-box">
<h2>Admin Login</h2>

<?php if ($error != "") echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="user" placeholder="Username" required>

    <div class="password-box">
        <input type="password" id="password" name="pass" placeholder="Password" required>
        <span onclick="togglePassword()">👁️</span>
    </div>

    <button type="submit" name="login">Login</button>
</form>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
