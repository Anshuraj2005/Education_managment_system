<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user/login.php");
    exit;
}

include __DIR__ . '/../../db.php';

$courses = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM courses ORDER BY id DESC");
    if ($result) {
        $courses = $result->fetch_all(MYSQLI_ASSOC);
    }
} else {
    die("Database connection failed.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>All Courses</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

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
          <a href="../students/all_students.php" class="block py-1 px-2 rounded bg-gray-700 text-white">All Students</a>
          <a href="../students/add_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Student</a>
          <a href="../students/pending_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Pending Students</a>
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

  <!-- Main content -->
  <main class="flex-1 p-8 overflow-auto">
    <h1 class="text-4xl font-extrabold mb-10 text-center text-gray-800 tracking-wide">All Courses</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10 max-w-7xl mx-auto">
      <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $index => $course): ?>
          <?php
          $images = [
              "https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80",
              "https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=600&q=80",
              "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80",
              "https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80",
              "https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=600&q=80",
          ];
          $img_url = $images[$index % count($images)];
          ?>
          <div class="bg-white rounded-lg shadow-lg hover:shadow-2xl transition-shadow duration-300 flex flex-col overflow-hidden max-h-[480px]">
            <img src="<?= $img_url ?>" alt="<?= htmlspecialchars($course['name']) ?>" class="w-full h-48 object-cover" />
            <div class="p-6 flex flex-col flex-grow text-center">
              <h2 class="text-2xl font-bold mb-3 text-gray-900"><?= htmlspecialchars($course['name']) ?></h2>
              <p class="text-gray-600 mb-2 flex-grow leading-relaxed">
                This course will help you develop important skills.
              </p>
              <div class="text-sm text-gray-500 mb-6">
                <strong>Duration:</strong> <?= htmlspecialchars($course['duration']) ?>
              </div>
              <a href="course_details.php?id=<?= $course['id'] ?>" 
                 class="mt-auto inline-block bg-blue-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-blue-700 transition">
                Read More
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-gray-600 col-span-full">No courses found.</p>
      <?php endif; ?>
    </div>
  </main>


  
<script>
  document.getElementById('studentsBtn').addEventListener('click', function() {
    document.getElementById('studentsMenu').classList.toggle('hidden');
  });

  document.getElementById('coursesBtn').addEventListener('click', function() {
    document.getElementById('coursesMenu').classList.toggle('hidden');
  });

  document.getElementById('feesBtn').addEventListener('click', function() {
    document.getElementById('feesMenu').classList.toggle('hidden');
  });

  // Initialize DataTable
  $(document).ready(function () {
    $('#studentsTable').DataTable({
      pageLength: 10,
      lengthMenu: [5, 10, 25, 50],
      order: [[0, 'desc']],
      columnDefs: [
        { orderable: false, targets: 5 } // Disable sorting on Actions column (now 5th index)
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
