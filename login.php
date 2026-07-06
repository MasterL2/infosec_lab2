<?php
session_start();
include('db.php');

$login_error = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, 'SELECT username, password FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $validLogin = false;
    if ($user) {
        $storedPassword = $user['password'];
        $validLogin = password_verify($password, $storedPassword) || $password === $storedPassword;
    }

    if ($validLogin) {
        $_SESSION['user'] = $username;
        header('Location: dashboard.php');
        exit();
    }

    $login_error = 'Invalid username or password.';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width: 520px;">
    <h2>Admin Login</h2>

    <?php if ($login_error !== '') { ?>
        <p style="color: #b91c1c; margin: 12px 0;"><?php echo htmlspecialchars($login_error); ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button name="login">Login</button>
    </form>

    <p style="margin-top: 14px;">No account yet?</p>
    <a href="register.php" class="btn btn-primary">📝 Register</a>
</div>
</body>
</html>