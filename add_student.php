<?php
session_start();
include('db.php');
include('crypto.php');

$error_message = '';

if (isset($_POST['add'])) {
    $student_id = trim($_POST['student_id'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $course_description = trim($_POST['course_description'] ?? '');
    $guardian_name = trim($_POST['guardian_name'] ?? '');

    if (!preg_match('/^[0-9]+$/', $phone) || strlen($phone) < 10 || strlen($phone) > 15) {
        $error_message = 'Invalid phone number. Please use numbers only (10 to 15 digits).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please provide a valid email address.';
    } elseif ($guardian_name === '') {
        $error_message = 'Guardian name is required.';
    }

    if ($error_message === '') {
        $encrypted_email = encryptValue($email);
        $encrypted_guardian_name = encryptValue($guardian_name);

        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO students (student_id, fullname, email, course, course_description, phone, guardian_name_enc) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $stmt,
            'sssssss',
            $student_id,
            $fullname,
            $encrypted_email,
            $course,
            $course_description,
            $phone,
            $encrypted_guardian_name
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: dashboard.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add Student</h2>

    <?php if ($error_message !== '') { ?>
        <p style="color: red; margin: 10px 0;"><?php echo htmlspecialchars($error_message); ?></p>
    <?php } ?>

    <form method="POST">
        Student ID: <input type="text" name="student_id" required><br>
        Full Name: <input type="text" name="fullname" required><br>
        Email: <input type="email" name="email" required><br>
        Phone: <input type="text" name="phone" required><br>
        Course: <input type="text" name="course" required><br>
        Course Description: <input type="text" name="course_description" required><br>
        Guardian Name (Encrypted): <input type="text" name="guardian_name" required><br>
        <button name="add">Add</button>
    </form>
</div>
</body>
</html>