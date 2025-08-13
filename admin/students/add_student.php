<?php
session_start();
include('../../db.php'); // Adjust path as needed

// Admin access check
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user/login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // plaintext password (not recommended for prod)
    $age = intval($_POST['age']);
    $course_id = intval($_POST['course_id']);

    if (empty($name) || empty($email) || empty($password) || $age < 1 || $course_id < 1) {
        $error = "Please fill in all fields correctly.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already exists.";
        } else {
            $stmt->close();

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, age, course_id, status) VALUES (?, ?, ?, ?, ?, 'approved')");
            $stmt->bind_param("sssii", $name, $email, $password, $age, $course_id);

            if ($stmt->execute()) {
                $success = "Student added successfully!";
            } else {
                $error = "Error adding student. Please try again.";
            }
            $stmt->close();
        }
    }
}

// Fetch courses for dropdown
$courses_result = $conn->query("SELECT id, name FROM courses ORDER BY name");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Student - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen bg-gray-100">

  <!-- Sidebar -->
  <aside class="w-72 bg-gray-800 text-white shadow-lg p-6 flex flex-col">
    <h1 class="text-3xl font-extrabold mb-10">Admin Panel</h1>

    <nav class="flex flex-col space-y-4">
      <a href="../dashboard.php" class="flex justify-between items-center w-full py-2 px-4 rounded bg-gray-700 hover:bg-gray-600 focus:outline-none font-semibold">
        Dashboard
      </a>

      <!-- Students Dropdown -->
      <div>
        <button id="studentsBtn" class="flex justify-between items-center w-full py-2 px-4 rounded hover:bg-gray-700 focus:outline-none font-semibold">
          Students
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <div id="studentsMenu" class="hidden flex flex-col pl-6 mt-2 space-y-1 text-gray-300">
          <a href="all_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Students</a>
          <a href="add_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Student</a>
          <a href="pending_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Pending Students</a>
          <a href="total_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Total Students</a>
        </div>
      </div>

      <!-- Courses Dropdown -->
      <div>
        <button id="coursesBtn" class="flex justify-between items-center w-full py-2 px-4 rounded hover:bg-gray-700 focus:outline-none font-semibold">
          Courses
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <div id="coursesMenu" class="hidden flex flex-col pl-6 mt-2 space-y-1 text-gray-300">
          <a href="../course/all_course.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Courses</a>
          <a href="../course/add_course.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Course</a>
        </div>
      </div>

      <!-- Fees Dropdown -->
      <div>
        <button id="feesBtn" class="flex justify-between items-center w-full py-2 px-4 rounded hover:bg-gray-700 focus:outline-none font-semibold">
          Fees
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <div id="feesMenu" class="hidden flex flex-col pl-6 mt-2 space-y-1 text-gray-300">
          <a href="../fees/add_fees.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Fees</a>
          <a href="../fees/collection.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Fee Collection</a>
        </div>
      </div>

      <!-- Logout -->
      <a href="../user/logout.php" class="mt-auto py-3 px-4 bg-red-600 rounded hover:bg-red-700 text-center font-semibold transition">
        Logout
      </a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-grow basis-[75%] p-8 bg-white text-black rounded shadow max-w-3xl mx-auto">
    <h2 class="text-3xl font-semibold mb-8">Add Student</h2>

    <?php if ($error): ?>
        <p class="mb-4 text-red-600"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="mb-4 text-green-600"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <input type="text" name="name" placeholder="Full Name" required
               class="w-full p-2 border rounded" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" />

        <input type="email" name="email" placeholder="Email" required
               class="w-full p-2 border rounded" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />

        <input type="password" name="password" placeholder="Password" required
               class="w-full p-2 border rounded" />

        <input type="number" name="age" placeholder="Age" required min="1"
               class="w-full p-2 border rounded" value="<?= isset($_POST['age']) ? (int)$_POST['age'] : '' ?>" />

        <select name="course_id" required class="w-full p-2 border rounded">
            <option value="">Select Course</option>
            <?php while ($course = $courses_result->fetch_assoc()): ?>
                <option value="<?= $course['id'] ?>" <?= (isset($_POST['course_id']) && $_POST['course_id'] == $course['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($course['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
            Add Student
        </button>
    </form>
  </main>

<script>
  // Dropdown toggles
  document.getElementById('studentsBtn').addEventListener('click', () => {
    document.getElementById('studentsMenu').classList.toggle('hidden');
  });
  document.getElementById('coursesBtn').addEventListener('click', () => {
    document.getElementById('coursesMenu').classList.toggle('hidden');
  });
  document.getElementById('feesBtn').addEventListener('click', () => {
    document.getElementById('feesMenu').classList.toggle('hidden');
  });
</script>

</body>
</html>
