<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../../user/login.php");
    exit;
}

// Fix the path to db.php
include('../../db.php');

if (!isset($_GET['id'])) {
    die("Student ID is missing");
}

$id = intval($_GET['id']);

// Prepare delete statement
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: all_students.php?msg=Student+deleted+successfully");
    exit;
} else {
    echo "Error deleting student: " . $conn->error;
}
?>
