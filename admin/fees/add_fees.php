<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: ../../user/login.php");
  exit;
}

include('../../db.php');

// Handle fee submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_fee'])) {
  $user_id = $_POST['user_id'];
  $amount = $_POST['amount'];
  $method = $_POST['method'];
  $date_paid = date('Y-m-d');

  $stmt = $conn->prepare("INSERT INTO fees (user_id, amount, method, date_paid) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("idss", $user_id, $amount, $method, $date_paid);

  if ($stmt->execute()) {
    echo "<script>alert('Fee added successfully.');</script>";
  } else {
    echo "<script>alert('Error adding fee.');</script>";
  }
}

// Fetch approved students
$result = $conn->query("SELECT users.*, courses.name AS course_name 
                        FROM users 
                        LEFT JOIN courses ON users.course_id = courses.id 
                        WHERE users.status = 'approved' 
                        ORDER BY users.id DESC");

$students = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Fees</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

  <style>
    table.dataTable {
      border-collapse: separate !important;
      border-spacing: 0 1em !important;
      width: 100% !important;
    }
    table.dataTable thead th {
      border-bottom: 2px solid #d1d5db;
      background-color: transparent !important;
      color: #374151;
      padding: 0.75rem 1rem;
      text-align: left;
    }
    table.dataTable tbody tr {
      background: white;
      box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
      border-radius: 0.375rem;
    }
    table.dataTable tbody td {
      padding: 0.75rem 1rem;
      vertical-align: middle;
    }
    .dataTables_filter input {
      border: 1px solid #d1d5db;
      padding: 0.5rem;
      border-radius: 0.375rem;
      outline: none;
      width: 300px;
      max-width: 100%;
    }
    .dataTables_paginate .paginate_button {
      background-color: #e5e7eb;
      border-radius: 0.375rem;
      padding: 0.25rem 0.75rem;
      margin: 0 0.25rem;
      cursor: pointer;
      color: #374151;
      font-weight: 600;
    }
    .dataTables_paginate .paginate_button.current,
    .dataTables_paginate .paginate_button:hover {
      background-color: #3b82f6;
      color: white !important;
    }
    .dataTables_length select {
      border: 1px solid #d1d5db;
      padding: 0.25rem 0.5rem;
      border-radius: 0.375rem;
      outline: none;
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Layout: Sidebar + Main -->
<div class="flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-72 bg-gray-800 text-white shadow-lg p-6 flex flex-col">
    <h1 class="text-3xl font-extrabold mb-10">Admin Panel</h1>

    <nav class="flex flex-col space-y-4">
      <a href="../dashboard.php" class="flex justify-between items-center w-full py-2 px-4 rounded bg-gray-700 hover:bg-gray-600 font-semibold">
        Dashboard
      </a>

      <!-- Students Dropdown -->
      <div>
        <button id="studentsBtn" class="flex justify-between items-center w-full py-2 px-4 rounded hover:bg-gray-700 font-semibold">
          Students
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <div id="studentsMenu" class="hidden flex flex-col pl-6 mt-2 space-y-1 text-gray-300">
          <a href="../students/all_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">All Students</a>
          <a href="../students/add_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Add Student</a>
          <a href="../students/pending_student.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Pending Students</a>
          <a href="../students/total_students.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Total Students</a>
        </div>
      </div>

      <!-- Courses Dropdown -->
      <div>
        <button id="coursesBtn" class="flex justify-between items-center w-full py-2 px-4 rounded hover:bg-gray-700 font-semibold">
          Courses
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
        <button id="feesBtn" class="flex justify-between items-center w-full py-2 px-4 rounded bg-gray-700 hover:bg-gray-700 font-semibold">
          Fees
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        <div id="feesMenu" class="flex flex-col pl-6 mt-2 space-y-1 text-gray-300">
          <a href="add_fees.php" class="block py-1 px-2 rounded bg-gray-700 text-white">Add Fees</a>
          <a href="collection.php" class="block py-1 px-2 rounded hover:bg-gray-700 hover:text-white">Fee Collection</a>
        </div>
      </div>

      <a href="../user/logout.php" class="mt-auto py-3 px-4 bg-red-600 rounded hover:bg-red-700 text-center font-semibold transition">
        Logout
      </a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8">
    <div class="bg-white rounded shadow p-6">
      <h1 class="text-3xl font-bold mb-6">Add Fees for Students</h1>
      <div class="overflow-x-auto">
        <table id="studentsTable" class="display">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Course</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($students as $stu): ?>
              <tr>
                <td><?= htmlspecialchars($stu['id']) ?></td>
                <td><?= htmlspecialchars($stu['name']) ?></td>
                <td><?= htmlspecialchars($stu['email']) ?></td>
                <td><?= htmlspecialchars($stu['course_name'] ?? 'N/A') ?></td>
                <td>
                  <button
                    class="bg-blue-600 text-white px-3 py-1 rounded open-modal"
                    data-id="<?= $stu['id'] ?>"
                    data-name="<?= htmlspecialchars($stu['name']) ?>"
                  >
                    Add Fee
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

</div>

<!-- Modal -->
<div id="feeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Add Fee for <span id="studentName"></span></h2>
    <form method="POST">
      <input type="hidden" name="user_id" id="userId" />
      <div class="mb-3">
        <label class="block mb-1 font-medium">Amount</label>
        <input type="number" step="0.01" name="amount" required class="w-full border px-3 py-2 rounded mt-1" />
      </div>
      <div class="mb-3">
        <label class="block mb-1 font-medium">Payment Method</label>
        <select name="method" required class="w-full border px-3 py-2 rounded mt-1">
          <option value="Cash">Cash</option>
          <option value="Online">Online</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 mt-4">
        <button type="button" id="closeModal" class="px-4 py-2 bg-gray-500 text-white rounded">Cancel</button>
        <button type="submit" name="add_fee" class="px-4 py-2 bg-green-600 text-white rounded">Submit</button>
      </div>
    </form>
  </div>
</div>

<!-- JS Scripts -->
<script>
  $(document).ready(function () {
    $('#studentsTable').DataTable({
      pageLength: 10,
      order: [[0, 'desc']],
      language: {
        searchPlaceholder: "Search students...",
        search: ""
      }
    });

    $('.open-modal').on('click', function () {
      const studentId = $(this).data('id');
      const studentName = $(this).data('name');
      $('#userId').val(studentId);
      $('#studentName').text(studentName);
      $('#feeModal').removeClass('hidden');
    });

    $('#closeModal').on('click', function () {
      $('#feeModal').addClass('hidden');
    });

    $('#studentsBtn').click(() => $('#studentsMenu').toggleClass('hidden'));
    $('#coursesBtn').click(() => $('#coursesMenu').toggleClass('hidden'));
    $('#feesBtn').click(() => $('#feesMenu').toggleClass('hidden'));
  });
</script>

</body>
</html>
