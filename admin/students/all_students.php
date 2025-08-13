<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: ../../user/login.php");
  exit;
}

include('../../db.php');

// Fetch students with their course names using LEFT JOIN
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
  <meta charset="UTF-8" />
  <title>All Students</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />

  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

  <style>
    /* DataTables + Tailwind tweaks */
    table.dataTable {
      border-collapse: separate !important;
      border-spacing: 0 1em !important;
      width: 100% !important;
    }
    table.dataTable thead th {
      border-bottom: 2px solid #d1d5db; /* Tailwind gray-300 */
      background-color: transparent !important;
      color: #374151; /* Tailwind gray-700 */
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
    /* Remove default DataTables input styling */
    .dataTables_filter input {
      border: 1px solid #d1d5db;
      padding: 0.5rem;
      border-radius: 0.375rem;
      outline: none;
      width: 300px;
      max-width: 100%;
    }
    /* Pagination buttons styled with Tailwind */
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
    /* Length dropdown */
    .dataTables_length select {
      border: 1px solid #d1d5db;
      padding: 0.25rem 0.5rem;
      border-radius: 0.375rem;
      outline: none;
    }
  </style>
</head>
<body class="min-h-screen flex bg-gray-100">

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
          <a href="all_students.php" class="block py-1 px-2 rounded bg-gray-700 text-white">All Students</a>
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
  <main class="flex-1 p-6 bg-white rounded shadow m-6 overflow-auto">
    <h1 class="text-3xl font-bold mb-6">All Students</h1>
    <div class="overflow-x-auto">
      <table id="studentsTable" class="display">
        <thead>
          <tr>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Email</th>
            <th class="px-4 py-2 text-left">Created At</th>
            <th class="px-4 py-2 text-left">Course</th>  <!-- New column for course -->
            <th class="px-4 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($students): ?>
            <?php foreach ($students as $stu): ?>
              <tr>
                <td><?= htmlspecialchars($stu['id']) ?></td>
                <td><?= htmlspecialchars($stu['name']) ?></td>
                <td><?= htmlspecialchars($stu['email']) ?></td>
                <td><?= htmlspecialchars($stu['created_at']) ?></td>
                <td><?= htmlspecialchars($stu['course_name'] ?? 'N/A') ?></td>
                <td class="space-x-2">
                  <a href="edit_student.php?id=<?= $stu['id'] ?>" class="bg-blue-600 hover:bg-blue-700 text-white py-1 px-3 rounded font-semibold transition">Edit</a>
                  <a href="delete_student.php?id=<?= $stu['id'] ?>" class="bg-red-600 hover:bg-green-700 text-white py-1 px-3 rounded font-semibold transition"
                     onclick="return confirm('Are you sure you want to delete this student?');">
                    Delete
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center py-4">No students found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      <a href="add_student.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        + Add New Student
      </a>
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
