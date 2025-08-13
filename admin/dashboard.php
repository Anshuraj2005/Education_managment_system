<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user/login.php");
    exit;
}

include('../db.php');

// Fetch dashboard stats
$result = $conn->query("SELECT COUNT(*) AS total_students FROM users WHERE status = 'approved'");
$total_students = $result ? $result->fetch_assoc()['total_students'] : 0;

$result = $conn->query("SELECT COUNT(*) AS new_students FROM users WHERE status = 'approved' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())");
$new_students = $result ? $result->fetch_assoc()['new_students'] : 0;

$result = $conn->query("SELECT COUNT(*) AS total_courses FROM courses");
$total_courses = $result ? $result->fetch_assoc()['total_courses'] : 0;

$result = $conn->query("SELECT IFNULL(SUM(amount), 0) AS fees_collected FROM fees WHERE MONTH(date_paid) = MONTH(CURRENT_DATE()) AND YEAR(date_paid) = YEAR(CURRENT_DATE())");
$fees_collected = $result ? $result->fetch_assoc()['fees_collected'] : 0;

function getLast6MonthsFees($conn) {
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date("Y-m", strtotime("-$i month"));
        $sql = "SELECT IFNULL(SUM(amount),0) AS total FROM fees WHERE DATE_FORMAT(date_paid, '%Y-%m') = '$month'";
        $result = $conn->query($sql);
        $amount = $result ? $result->fetch_assoc()['total'] : 0;
        $months[] = ['month' => date("M Y", strtotime($month)), 'amount' => (float)$amount];
    }
    return $months;
}

$feesDataJson = json_encode(getLast6MonthsFees($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="flex min-h-screen bg-gray-900 text-white">

  <!-- Sidebar -->
  <aside class="w-72 bg-gray-800 shadow-lg p-6 flex flex-col">
    <h1 class="text-3xl font-extrabold mb-10">Admin Panel</h1>

    <nav class="flex flex-col space-y-4">

      <button id="dashBtn" class="flex justify-between items-center w-full py-2 px-4 rounded bg-gray-700 hover:bg-gray-600 focus:outline-none font-semibold">
        Dashboard
      </button>

      <!-- Students Dropdown -->
      <div>
        <button id="studentsBtn" class="flex justify-between items-center w-full py-2 px-4 rounded hover:bg-gray-700 focus:outline-none font-semibold">
          Students
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <div id="studentsMenu" class="hidden flex flex-col pl-6 mt-2 space-y-1 text-gray-300">
          <a href="students/all_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Students</a>
          <a href="students/add_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Student</a>
          <a href="students/pending_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Pending Students</a>
          <a href="students/total_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Total Students</a>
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
          <a href="course/all_course.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Courses</a>
          <a href="course/add_course.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Course</a>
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
          <a href="fees/add.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Fees</a>
          <a href="fees/collection.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Fee Collection</a>
        </div>
      </div>

      <!-- Logout -->
      <a href="../user/logout.php" class="mt-auto py-3 px-4 bg-red-600 rounded hover:bg-red-700 text-center font-semibold transition">
        Logout
      </a>

    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-grow basis-[75%] p-8 bg-white text-black rounded shadow">
    <h2 class="text-3xl font-semibold mb-8">Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

      <div class="bg-white p-6 rounded shadow text-center">
        <h3 class="text-lg font-semibold mb-2 text-blue-600">Total Students</h3>
        <p class="text-3xl font-bold text-blue-700"><?= htmlspecialchars($total_students) ?></p>
      </div>

      <div class="bg-white p-6 rounded shadow text-center">
        <h3 class="text-lg font-semibold mb-2 text-green-600">New Students (This Month)</h3>
        <p class="text-3xl font-bold text-green-700"><?= htmlspecialchars($new_students) ?></p>
      </div>

      <div class="bg-white p-6 rounded shadow text-center">
        <h3 class="text-lg font-semibold mb-2 text-purple-600">Total Courses</h3>
        <p class="text-3xl font-bold text-purple-700"><?= htmlspecialchars($total_courses) ?></p>
      </div>

      <div class="bg-white p-6 rounded shadow text-center">
        <h3 class="text-lg font-semibold mb-2 text-yellow-600">Fees Collected (This Month)</h3>
        <p class="text-3xl font-bold text-yellow-700">₹<?= number_format($fees_collected, 2) ?></p>
      </div>

    </div>

    <div class="bg-white p-6 rounded shadow">
      <h3 class="text-xl font-semibold mb-4">Monthly Fee Collection (Last 6 Months)</h3>
      <canvas id="feesChart" class="w-full h-64"></canvas>
    </div>
  </main>

  <script>
    document.getElementById('studentsBtn').addEventListener('click', () => {
      document.getElementById('studentsMenu').classList.toggle('hidden');
    });
    document.getElementById('coursesBtn').addEventListener('click', () => {
      document.getElementById('coursesMenu').classList.toggle('hidden');
    });
    document.getElementById('feesBtn').addEventListener('click', () => {
      document.getElementById('feesMenu').classList.toggle('hidden');
    });

    const ctx = document.getElementById('feesChart').getContext('2d');

    const feesData = <?= $feesDataJson ?>;

    const labels = feesData.map(item => item.month);
    const data = feesData.map(item => item.amount);

    new Chart(ctx, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Fees Collected',
          data,
          fill: true,
          backgroundColor: 'rgba(253, 230, 138, 0.5)', // yellow
          borderColor: 'rgba(202, 138, 4, 1)', // darker yellow
          borderWidth: 2,
          tension: 0.3
        }]
      },
      options: {
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  </script>

</body>
</html>
