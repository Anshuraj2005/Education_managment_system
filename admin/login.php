<?php
session_start();

// Include DB connection from root folder
include __DIR__ . '/../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_username = trim($_POST['username']);
    $admin_password = trim($_POST['password']);

    // Simple query to check admin login (no hashing)
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
    $stmt->bind_param('ss', $admin_username, $admin_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Login successful
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin_username;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">

  <div class="bg-white p-8 rounded shadow-md w-96">
    <h1 class="text-2xl mb-6 text-center font-bold">Admin Login</h1>
    
    <?php if ($error): ?>
      <p class="bg-red-100 text-red-700 p-2 rounded mb-4"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
      <label class="block mb-2 font-semibold">Username</label>
      <input type="text" name="username" required class="w-full border px-3 py-2 mb-4 rounded" />

      <label class="block mb-2 font-semibold">Password</label>
      <input type="password" name="password" required class="w-full border px-3 py-2 mb-6 rounded" />

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
        Login
      </button>
    </form>
  </div>

</body>
</html>
