<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: ../../user/login.php");
  exit;
}

include('../../db.php');

// Get selected month/year or default to current month
$selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
$selectedMonth = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');

// Prepare date range for the query
$startDate = "$selectedYear-" . str_pad($selectedMonth, 2, '0', STR_PAD_LEFT) . "-01";
$endDate = date("Y-m-t", strtotime($startDate)); // last day of month

// Fetch fees collected in selected month with user info
$stmt = $conn->prepare("
  SELECT fees.*, users.name AS student_name, users.email 
  FROM fees 
  JOIN users ON fees.user_id = users.id
  WHERE fees.date_paid BETWEEN ? AND ?
  ORDER BY fees.date_paid DESC
");
$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();
$fees = $result->fetch_all(MYSQLI_ASSOC);

// Calculate total fees for that month
$totalFees = 0;
foreach ($fees as $fee) {
  $totalFees += $fee['amount'];
}

// Get distinct year-month combinations from fees for dropdown
$monthsResult = $conn->query("
  SELECT DISTINCT YEAR(date_paid) AS year, MONTH(date_paid) AS month 
  FROM fees
  ORDER BY year DESC, month DESC
");
$availableMonths = $monthsResult->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Fee Collection</title>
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
            <a href="all_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Students</a>
            <a href="add_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Student</a>
            <a href="pending_student.php" class="block py-1 px-2 rounded bg-gray-700 text-white">Pending Students</a>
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
          <button id="feesBtn" class="flex justify-between items-center w-full py-2 px-4 rounded bg-gray-700 text-white font-semibold" aria-expanded="true">
            Fees
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div id="feesMenu" class="flex flex-col pl-6 mt-2 space-y-1 text-white">
            <a href="../fees/add_fees.php" class="block py-1 px-2 rounded hover:bg-gray-600">Add Fees</a>
            <a href="collection.php" class="block py-1 px-2 rounded bg-gray-600">Fee Collection</a>
          </div>
        </div>

        <!-- Logout -->
        <a href="../user/logout.php" class="mt-auto py-3 px-4 bg-red-600 rounded hover:bg-red-700 text-center font-semibold transition">
          Logout
        </a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-auto">
      <h1 class="text-3xl font-bold mb-6">Fee Collection</h1>

      <!-- Month Selector -->
      <form method="GET" class="mb-6 flex items-center gap-4 max-w-md">
        <label for="month" class="font-semibold">Select Month:</label>
        <select name="year" id="year" class="border rounded px-3 py-2">
          <?php
          // Get distinct years from available months
          $years = array_unique(array_column($availableMonths, 'year'));
          foreach ($years as $year) {
            $selected = ($year == $selectedYear) ? 'selected' : '';
            echo "<option value=\"$year\" $selected>$year</option>";
          }
          ?>
        </select>
        <select name="month" id="month" class="border rounded px-3 py-2">
          <?php
          for ($m=1; $m<=12; $m++) {
            $selected = ($m == $selectedMonth) ? 'selected' : '';
            $monthName = date('F', mktime(0,0,0,$m,1));
            echo "<option value=\"$m\" $selected>$monthName</option>";
          }
          ?>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
      </form>

      <!-- Total Fees -->
      <div class="mb-6 text-lg font-semibold max-w-md">
        Total Fees Collected in 
        <?= htmlspecialchars(date('F Y', strtotime($startDate))) ?>: 
<span class="text-green-600">&#8377;<?= number_format($totalFees, 2) ?></span>
      </div>

      <!-- Fees Table -->
      <div class="overflow-x-auto bg-white rounded shadow p-4 max-w-5xl">
        <table class="min-w-full table-auto border-collapse border border-gray-200">
          <thead>
            <tr class="bg-gray-100">
              <th class="border border-gray-300 px-4 py-2 text-left">Date Paid</th>
              <th class="border border-gray-300 px-4 py-2 text-left">Student Name</th>
              <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
              <th class="border border-gray-300 px-4 py-2 text-left">Amount</th>
              <th class="border border-gray-300 px-4 py-2 text-left">Payment Method</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($fees) === 0): ?>
              <tr>
                <td colspan="5" class="text-center p-4 text-gray-500">No fees collected in this month.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($fees as $fee): ?>
                <tr class="hover:bg-gray-50">
                  <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars(date('Y-m-d', strtotime($fee['date_paid']))) ?></td>
                  <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($fee['student_name']) ?></td>
                  <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($fee['email']) ?></td>
                  <td class="border border-gray-300 px-4 py-2">₹<?= number_format($fee['amount'], 2) ?></td>
                  <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($fee['method']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </main>

  </div>

  <script>
    // Sidebar dropdown toggles
    function toggleMenu(buttonId, menuId) {
      const btn = document.getElementById(buttonId);
      const menu = document.getElementById(menuId);
      btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
      });
    }
    toggleMenu('studentsBtn', 'studentsMenu');
    toggleMenu('coursesBtn', 'coursesMenu');
    toggleMenu('feesBtn', 'feesMenu'); // this one is open by default, but can be toggled

  </script>

</body>
</html>
