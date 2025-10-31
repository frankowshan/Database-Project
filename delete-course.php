<?php
// delete-course.php
include 'db.php';

// Function to redirect with message
function redirect_with_msg($msg) {
    header('Location: courses.php?msg=' . urlencode($msg));
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_with_msg('Invalid request method.');
}

// Check if course_id exists
if (!isset($_POST['course_id']) || !is_numeric($_POST['course_id'])) {
    redirect_with_msg('Invalid course ID.');
}

$course_id = (int) $_POST['course_id'];

// Prepare delete query
$stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
$stmt->bind_param("i", $course_id);

try {
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        redirect_with_msg('Course deleted successfully.');
    } else {
        redirect_with_msg('Course not found, nothing was deleted.');
    }
} catch (mysqli_sql_exception $e) {
    // If course is linked to other tables (foreign key constraint), deletion may fail
    redirect_with_msg('Unable to delete this course. It may be linked to other records.');
}

$stmt->close();
$conn->close();
?>
