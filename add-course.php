<?php
include 'db.php';

// Initialize message
$msg = "";

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_name = trim($_POST['course_name']);
    $course_code = trim($_POST['course_code']);
    $description = trim($_POST['description']);

    if ($course_name == "" || $course_code == "") {
        $msg = "Course Name and Course Code are required.";
    } else {
        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO courses (course_name, course_code, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $course_name, $course_code, $description);

        try {
            $stmt->execute();
            header("Location: courses.php?msg=Course added successfully!");
            exit();
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $msg = "Course Code must be unique. This code already exists.";
            } else {
                $msg = "Error: " . $e->getMessage();
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Course</title>
    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --accent-start: #7c6ef1;
            --accent-end: #6a55e7;
            --muted: #6b7280;
            --rounded: 14px;
        }
        * {
            box-sizing: border-box;
            font-family: "Inter", "Segoe UI", Roboto, system-ui, -apple-system, Arial, sans-serif;
        }
        body {
            margin: 0;
            background: var(--bg);
            color: #111;
            padding: 40px 20px;
        }
        .container {
            max-width: 760px;
            margin: 0 auto;
        }
        .header {
            background: linear-gradient(135deg, var(--accent-start), var(--accent-end));
            color: white;
            border-radius: var(--rounded);
            padding: 20px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 22px rgba(108, 92, 231, 0.25);
            margin-bottom: 22px;
        }
        h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }
        .header small {
            display: block;
            font-size: 13px;
            opacity: 0.9;
            margin-top: 6px;
        }
        .card {
            background: var(--card);
            border-radius: var(--rounded);
            padding: 26px 28px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
            transition: box-shadow 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 8px 26px rgba(15, 23, 42, 0.08);
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #1f2937;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: var(--accent-start);
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
        }
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        .form-row {
            margin-bottom: 18px;
        }
        .btn {
            background: linear-gradient(90deg, var(--accent-start), var(--accent-end));
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(108, 92, 231, 0.25);
            transition: all 0.25s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(108, 92, 231, 0.35);
        }
        .btn.secondary {
            background: #f3f4ff;
            color: #4c1d95;
            font-weight: 600;
            box-shadow: none;
            transition: all 0.25s ease;
        }
        .btn.secondary:hover {
            background: #e0e7ff;
            transform: translateY(-2px);
        }
        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 10px;
        }
        .msg {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div>
                <h1>Add New Course</h1>
                <small>Fill out the following details to create a new course.</small>
            </div>
            <div>
                <a href="courses.php" class="btn secondary" style="text-decoration:none;padding:8px 12px;">← Back to Courses</a>
            </div>
        </header>

        <main class="card">
            <?php if($msg != ""): ?>
                <div class="msg"><?php echo $msg; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <label>Course Name *</label>
                    <input type="text" name="course_name" required placeholder="e.g., Bachelor of Science in Information Technology">
                </div>

                <div class="form-row">
                    <label>Course Code *</label>
                    <input type="text" name="course_code" required placeholder="e.g., BSIT-101">
                </div>

                <div class="form-row">
                    <label>Description</label>
                    <textarea name="description" placeholder="Enter course description (optional)"></textarea>
                </div>

                <div class="actions">
                    <button type="submit" class="btn">Save Course</button>
                    <a href="courses.php" class="btn secondary" style="text-decoration:none;">Cancel</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
