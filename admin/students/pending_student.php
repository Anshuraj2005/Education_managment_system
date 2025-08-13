<?php
session_start();
include('../../db.php'); // Adjust path if needed

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user/login.php");
    exit;
}

$message = '';
$error = '';

// Handle Approve or Delete actions
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] === 'approve') {
        $stmt = $conn->prepare("UPDATE users SET status = 'approved' WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Student approved successfully.";
        } else {
            $error = "Failed to approve student.";
        }
        $stmt->close();
    } elseif ($_GET['action'] === 'delete') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Student deleted successfully.";
        } else {
            $error = "Failed to delete student.";
        }
        $stmt->close();
    }
}

// Fetch pending students with course names
$sql = "SELECT users.id, users.name, users.email, users.age, courses.name AS course_name 
        FROM users 
        LEFT JOIN courses ON users.course_id = courses.id 
        WHERE users.status = 'pending' 
        ORDER BY users.name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Pending Students - Admin Panel</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <style>
        /* Override DataTables default styles for better Tailwind integration */
        table.dataTable {
            border-collapse: separate !important;
            border-spacing: 0 1em !important;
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
    </style>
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
  <main class="flex-grow basis-[75%] p-8 bg-white text-black rounded shadow max-w-6xl mx-auto overflow-auto">

    <h2 class="text-3xl font-semibold mb-6">Pending Student Registrations</h2>

    <?php if ($message): ?>
      <p class="mb-4 text-green-600 font-semibold"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
      <p class="mb-4 text-red-600 font-semibold"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
      <table id="pendingTable" class="display w-full" style="width:100%">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Course</th>
            <th class="text-center" style="width: 160px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($student = $result->fetch_assoc()): ?>
          <tr class="rounded">
            <td><?= htmlspecialchars($student['name']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= (int)$student['age'] ?></td>
            <td><?= htmlspecialchars($student['course_name'] ?? 'N/A') ?></td>
            <td>
              <div class="flex justify-center space-x-3">
                <a href="?action=approve&id=<?= $student['id'] ?>"
                   class="bg-green-600 hover:bg-green-700 text-white py-1 px-3 rounded font-semibold transition"
                >Approve</a>
                <a href="?action=delete&id=<?= $student['id'] ?>"
                   onclick="return confirm('Are you sure to delete this student?')"
                   class="bg-red-600 hover:bg-red-700 text-white py-1 px-3 rounded font-semibold transition"
                >Delete</a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No pending students found.</p>
    <?php endif; ?>

  </main>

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
