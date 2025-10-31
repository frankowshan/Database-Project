<?php
// edit-course.php
include 'db.php';

// Helper: redirect back to courses with message
function redirect_with_msg($msg) {
    header('Location: courses.php?msg=' . urlencode($msg));
    exit();
}

// Get ID from query
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect_with_msg('Invalid course ID.');
}
$course_id = (int) $_GET['id'];

// Fetch course
$stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$res = $stmt->get_result();
$course = $res->fetch_assoc();
$stmt->close();

if (!$course) {
    redirect_with_msg('Course not found.');
}

// Initialize message for display (if update error)
$msg = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = trim($_POST['course_name'] ?? '');
    $course_code = trim($_POST['course_code'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($course_name === '' || $course_code === '') {
        $msg = "Course Name and Course Code are required.";
    } else {
        // Update using prepared statement
        $update = $conn->prepare("UPDATE courses SET course_name = ?, course_code = ?, description = ? WHERE course_id = ?");
        $update->bind_param("sssi", $course_name, $course_code, $description, $course_id);
        try {
            $update->execute();

            // If affected_rows is 0, it might be because no changes were made.
            if ($update->affected_rows >= 0) {
                $update->close();
                redirect_with_msg('Course updated successfully!');
            } else {
                $msg = 'No changes were made.';
                $update->close();
            }
        } catch (mysqli_sql_exception $e) {
            // Handle duplicate course_code error gracefully
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $msg = "Course Code must be unique. This code already exists.";
            } else {
                // Generic error (for debugging you can expose $e->getMessage() in dev)
                $msg = "An error occurred while updating the course.";
            }
            $update->close();
        }
    }

    // If there was an error, update $course array so form shows submitted values (so user doesn't lose input)
    if ($msg !== '') {
        $course['course_name'] = htmlspecialchars($course_name, ENT_QUOTES | ENT_SUBSTITUTE);
        $course['course_code'] = htmlspecialchars($course_code, ENT_QUOTES | ENT_SUBSTITUTE);
        $course['description'] = htmlspecialchars($description, ENT_QUOTES | ENT_SUBSTITUTE);
    } else {
        // Successful redirect already occurred above
        exit();
    }
} else {
    // Populate form fields from DB (sanitize for HTML output)
    $course['course_name'] = htmlspecialchars($course['course_name'], ENT_QUOTES | ENT_SUBSTITUTE);
    $course['course_code'] = htmlspecialchars($course['course_code'], ENT_QUOTES | ENT_SUBSTITUTE);
    $course['description'] = htmlspecialchars($course['description'], ENT_QUOTES | ENT_SUBSTITUTE);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Edit Course — #<?php echo $course_id; ?></title>

    <style>
        :root{
            --bg:#f5f7fb;
            --card:#ffffff;
            --accent-start:#6c5ce7;
            --accent-end:#5a4bd6;
            --muted:#6b7280;
            --danger:#ef4444;
            --rounded:12px;
        }
        *{box-sizing:border-box;font-family:Inter,Segoe UI,Roboto,system-ui,-apple-system,Arial, sans-serif}
        body{margin:0;background:var(--bg);color:#111;padding:28px;}
        .container{max-width:760px;margin:0 auto;}
        .header{
            background: linear-gradient(135deg,var(--accent-start),var(--accent-end));
            color:white;border-radius:var(--rounded);padding:18px 20px;display:flex;justify-content:space-between;align-items:center;
            box-shadow: 0 6px 20px rgba(92,65,192,0.12);margin-bottom:18px;
        }
        h1{margin:0;font-size:18px}
        .card{background:var(--card);border-radius:var(--rounded);padding:18px;box-shadow:0 6px 18px rgba(15,23,42,0.04)}
        label{display:block;font-weight:600;margin-bottom:6px}
        input[type="text"], textarea{
            width:100%;padding:10px;border:1px solid #e6e9ef;border-radius:8px;font-size:14px;
        }
        textarea{min-height:120px;resize:vertical}
        .form-row{margin-bottom:14px}
        .btn{
            background:linear-gradient(90deg,var(--accent-start),var(--accent-end));color:white;border:none;padding:10px 16px;border-radius:10px;font-weight:700;cursor:pointer;
        }
        .btn.secondary{background:#f3f4ff;color:#312e81}
        .actions{display:flex;gap:10px;align-items:center;margin-top:8px}
        .back-link{color:var(--muted);text-decoration:none}
        .msg{background:#fee2e2;color:#9b1c1c;padding:10px;border-radius:8px;margin-bottom:12px}
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div>
                <h1>Edit Course — #<?php echo $course_id; ?></h1>
                <div style="font-size:13px;opacity:0.9;margin-top:6px">Modify course details and save changes.</div>
            </div>
            <div>
                <a href="courses.php" class="btn secondary" style="text-decoration:none;padding:8px 12px">← Back to Courses</a>
            </div>
        </header>

        <main class="card">
            <?php if ($msg !== ''): ?>
                <div class="msg"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <label for="course_name">Course Name *</label>
                    <input id="course_name" name="course_name" type="text" required value="<?php echo $course['course_name']; ?>" placeholder="e.g., Bachelor of Science in Information Technology">
                </div>

                <div class="form-row">
                    <label for="course_code">Course Code *</label>
                    <input id="course_code" name="course_code" type="text" required value="<?php echo $course['course_code']; ?>" placeholder="e.g., BSIT-101">
                </div>

                <div class="form-row">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Enter course description (optional)"><?php echo $course['description']; ?></textarea>
                </div>

                <div class="actions">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="courses.php" class="back-link" style="margin-left:6px">Cancel</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
