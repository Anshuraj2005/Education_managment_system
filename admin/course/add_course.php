<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user/login.php");
    exit;
}

include __DIR__ . '/../../db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $duration = trim($_POST['duration']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = __DIR__ . '/../../uploads/courses/';
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            $destPath = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imagePathForDb = 'uploads/courses/' . $newFileName;
            } else {
                $error = 'Error moving uploaded file.';
            }
        } else {
            $error = 'Upload failed. Allowed file types: ' . implode(', ', $allowedExtensions);
        }
    } else {
        $imagePathForDb = null;
    }

    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO courses (name, duration, created_at, image) VALUES (?, ?, NOW(), ?)");
        $stmt->bind_param('sss', $name, $duration, $imagePathForDb);

        if ($stmt->execute()) {
            $success = "Course added successfully!";
        } else {
            $error = "Database insert error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="flex min-h-screen">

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
          <a href="../students/all_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Students</a>
          <a href="../students/add_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Student</a>
          <a href="../students/pending_student.php" class="block py-1 px-2 rounded bg-gray-700 text-white">Pending Students</a>
          <a href="../students/total_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Total Students</a>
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
          <a href="all_course.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Courses</a>
          <a href="add_course.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Course</a>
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
  <main class="flex-grow p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded shadow">
      <h1 class="text-3xl font-bold mb-6 text-center">Add Course</h1>

      <?php if ($error): ?>
          <p class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <?php if ($success): ?>
          <p class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= htmlspecialchars($success) ?></p>
      <?php endif; ?>

      <form method="POST" action="" enctype="multipart/form-data" class="space-y-5">
          <div>
              <label class="block mb-1 font-semibold">Course Name</label>
              <input type="text" name="name" required class="w-full border px-3 py-2 rounded" />
          </div>

          <div>
              <label class="block mb-1 font-semibold">Duration</label>
              <input type="text" name="duration" required placeholder="e.g. 3 Months" class="w-full border px-3 py-2 rounded" />
          </div>

          <div>
              <label class="block mb-1 font-semibold">Course Image (optional)</label>
              <input type="file" name="image" accept="image/*" class="w-full" />
          </div>

          <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition font-semibold">
              Add Course
          </button>
      </form>
    </div>
  </main>

</div>



<script>
  // Sidebar dropdown toggles
  document.getElementById('studentsBtn').addEventListener('click', () => {
    document.getElementById('studentsMenu').classList.toggle('hidden');
  });
  document.getElementById('coursesBtn').addEventListener('click', () => {
    document.getElementById('coursesMenu').classList.toggle('hidden');
  });
  document.getElementById('feesBtn').addEventListener('click', () => {
    document.getElementById('feesMenu').classList.toggle('hidden');
  });

  // Initialize DataTables
  $(document).ready(function () {
    $('#pendingTable').DataTable({
      pageLength: 10,
      lengthMenu: [5, 10, 25, 50],
      order: [[0, 'asc']],
      columnDefs: [
        { orderable: false, targets: 4 }
      ],
      language: {
        searchPlaceholder: "Search students...",
        search: ""
      },
      dom: '<"flex justify-between items-center mb-4"lf>t<"mt-4"ip>'
    });
  });
</script>
</body>
</html>
