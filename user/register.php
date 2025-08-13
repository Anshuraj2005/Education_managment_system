<?php
session_start();
include('../db.php'); // Correct path to db.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $age = intval($_POST['age']);
    $course_id = intval($_POST['course_id']);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Email already registered.";
    } else {
        $stmt->close();

        // Insert new user with status = 'pending'
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, age, course_id, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("sssii", $name, $email, $password, $age, $course_id);

        if ($stmt->execute()) {
            $success = "Registration successful! Wait for admin approval.";
        } else {
            $error = "Registration failed, please try again.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>User Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <form method="POST" class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Student Registration</h2>

        <?php if (!empty($error)): ?>
            <p class="mb-4 text-red-600"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <p class="mb-4 text-green-600"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <input type="text" name="name" placeholder="Full Name" required
               class="w-full p-2 mb-4 border rounded" />

        <input type="email" name="email" placeholder="Email" required
               class="w-full p-2 mb-4 border rounded" />

        <input type="password" name="password" placeholder="Password" required
               class="w-full p-2 mb-4 border rounded" />

        <input type="number" name="age" placeholder="Age" required min="1"
               class="w-full p-2 mb-4 border rounded" />
<select name="course_id" required class="w-full p-2 mb-6 border rounded">
    <option value="">Select Course</option>
    <?php
    // Fetch courses from DB
    $courses = $conn->query("SELECT id, name FROM courses");
    while ($course = $courses->fetch_assoc()) {
        echo "<option value=\"{$course['id']}\">" . htmlspecialchars($course['name']) . "</option>";
    }
    ?>
</select>


        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
            Register
        </button>
    </form>

</body>
</html>
