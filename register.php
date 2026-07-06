<?php
session_start();
include('db.php');

$message = '';
$message_type = '';

function isStrongPassword(string $password): bool {
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/', $password) === 1;
}

if (isset($_POST['register'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {
        $message = 'Username is required.';
        $message_type = 'error';
    } elseif (!isStrongPassword($password)) {
        $message = 'Password rejected: must be at least 8 chars and include uppercase, lowercase, number, and special character.';
        $message_type = 'error';
    } else {
        $checkStmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($checkStmt, 's', $username);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $message = 'Username already exists.';
            $message_type = 'error';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = mysqli_prepare($conn, 'INSERT INTO users (username, password) VALUES (?, ?)');
            mysqli_stmt_bind_param($insertStmt, 'ss', $username, $hashedPassword);
            mysqli_stmt_execute($insertStmt);
            mysqli_stmt_close($insertStmt);

            $message = 'Registration successful. You can now log in.';
            $message_type = 'success';
        }

        mysqli_stmt_close($checkStmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width: 500px;">
    <h2>Create Account</h2>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" id="registerForm">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <small id="passwordHint" class="hint">
                Use at least 8 characters with uppercase, lowercase, number, and special character.
            </small>
        </div>
        <button type="submit" name="register" class="btn btn-primary btn-block">Register</button>
    </form>

    <div class="examples">
        <p>Accepted example: <code>Strong@123</code></p>
        <p>Rejected example: <code>weakpass</code></p>
    </div>

    <p class="back-link">
        <a href="login.php" class="btn btn-secondary">⬅ Back to Login</a>
    </p>
</div>

<script>
const passwordInput = document.getElementById('password');
const passwordHint = document.getElementById('passwordHint');
const registerForm = document.getElementById('registerForm');
const strongPasswordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/;

passwordInput.addEventListener('input', () => {
    if (strongPasswordRegex.test(passwordInput.value)) {
        passwordHint.textContent = '✅ Strong password';
        passwordHint.className = 'hint valid';
    } else {
        passwordHint.textContent = '❌ Needs uppercase, lowercase, number, special character, min 8 chars';
        passwordHint.className = 'hint invalid';
    }
});

registerForm.addEventListener('submit', (event) => {
    if (!strongPasswordRegex.test(passwordInput.value)) {
        event.preventDefault();
        passwordHint.textContent = '❌ Cannot submit – password does not meet requirements.';
        passwordHint.className = 'hint invalid';
    }
});
</script>
</body>
</html>