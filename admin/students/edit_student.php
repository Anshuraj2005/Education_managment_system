<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: ../user/login.php");
  exit;
}

include('../../db.php');

$id = $_GET['id'] ?? null;
if (!$id) {
  header("Location: all_students.php");
  exit;
}

// Fetch student info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
  echo "Student not found.";
  exit;
}

// Fetch all courses to populate dropdown
$courses_result = $conn->query("SELECT id, name FROM courses ORDER BY name ASC");
$courses = $courses_result ? $courses_result->fetch_all(MYSQLI_ASSOC) : [];

$name = $student['name'];
$email = $student['email'];
$age = $student['age'];
$course_id = $student['course_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $age = (int)$_POST['age'];
  $course_id = (int)($_POST['course_id'] ?? 0);

  if ($name === "") $errors[] = "Name is required.";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
  if ($age < 1) $errors[] = "Age must be greater than 0.";
  if ($course_id < 1) $errors[] = "Course is required.";

  if (empty($errors)) {
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, age = ?, course_id = ? WHERE id = ?");
    $stmt->bind_param("ssiii", $name, $email, $age, $course_id, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: all_students.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Student</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

  <div class="w-full max-w-lg bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Student</h2>

    <?php if (!empty($errors)): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded mb-4">
        <?php foreach ($errors as $error): ?>
          <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Name</label>
        <input type="text" name="name" required class="w-full border px-3 py-2 rounded" value="<?= htmlspecialchars($name) ?>">
      </div>

      <div>
        <label class="block text-sm font-medium">Email</label>
        <input type="email" name="email" required class="w-full border px-3 py-2 rounded" value="<?= htmlspecialchars($email) ?>">
      </div>

      <div>
        <label class="block text-sm font-medium">Age</label>
        <input type="number" name="age" min="1" required class="w-full border px-3 py-2 rounded" value="<?= htmlspecialchars($age) ?>">
      </div>

      <div>
        <label class="block text-sm font-medium">Course</label>
        <select name="course_id" required class="w-full border px-3 py-2 rounded">
          <option value="">-- Select Course --</option>
          <?php foreach ($courses as $course): ?>
            <option value="<?= $course['id'] ?>" <?= ($course['id'] == $course_id) ? 'selected' : '' ?>>
              <?= htmlspecialchars($course['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Update Student</button>
    </form>
  </div>

</body>
</html>
