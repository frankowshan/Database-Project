<?php
include 'db.php'; // database connection

// fetch all courses
$sql = "SELECT * FROM courses ORDER BY created_at DESC";
$result = $conn->query($sql);

// optional message (after add/edit/delete)
$msg = '';
if (isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
}
?>

<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Courses — Admin</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        :root {
            --bg: #f3f0ff;
            --card: #ffffff;
            --accent: #6c5ce7;
            --accent2: #5a4bd6;
            --muted: #6b7280;
            --text: #1f2937;
            --rounded: 14px;
            --shadow: 0 6px 16px rgba(108, 92, 231, 0.15);
        }

        * {
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #f7f5ff, #eceaff);
            color: var(--text);
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Header Card */
        .header-card {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            border-radius: var(--rounded);
            padding: 22px 24px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .header-card h1 {
            margin: 0;
            font-size: 22px;
        }
        .header-card p {
            margin: 4px 0 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: 0.2s ease;
        }
        .btn.primary {
            background: linear-gradient(90deg, #7c6ef1, #6a55e7);
            color: #fff;
            box-shadow: 0 4px 14px rgba(92, 65, 192, 0.2);
        }
        .btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(92, 65, 192, 0.25);
        }

        /* Card */
        .card {
            background: var(--card);
            border-radius: var(--rounded);
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        /* Message */
        .msg {
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid rgba(6,95,70,0.08);
        }

        /* Table */
        .table-wrap {
            overflow-x: auto;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #f0f0f5;
            text-align: left;
        }
        th {
            font-size: 13px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        td {
            font-size: 14px;
            color: var(--text);
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .action-edit, .action-delete button {
            font-size: 13px;
            padding: 8px 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .action-edit {
            background: #ede9fe;
            color: #5b21b6;
        }

        .action-delete button {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 40px 0;
            color: var(--muted);
        }

        @media (max-width: 720px) {
            body { padding: 16px; }
            .header-card { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header-card">
        <div>
            <h1>Courses</h1>
            <p>Manage all available courses — add, edit or remove courses.</p>
        </div>
        <a href="add-course.php" class="btn primary">➕ Add New Course</a>
    </div>

    <main class="card">
        <?php if ($msg): ?>
            <div class="msg"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="table-wrap">
            <?php if ($result && $result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Course Name</th>
                            <th>Course Code</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo (int)$row['course_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['course_code']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['description'] ?: '— no description —')); ?></td>
                                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="edit-course.php?id=<?php echo (int)$row['course_id']; ?>" class="action-edit">Edit</a>
                                        <form action="delete-course.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this course?');">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty">
                    <p><strong>No courses found.</strong></p>
                    <p style="margin-top:8px;">Click “Add New Course” to create your first one.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

</div>
</body>
</html>
