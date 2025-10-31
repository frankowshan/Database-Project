<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student Information System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{
            margin: 0; padding: 0; box-sizing: border-box; font-family: "Poppins", sans-serif;
        }
        body {
            background: linear-gradient(135deg, #6e48aa, #9d50bb, #6e48aa);
            background-size: 400% 400%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: gradient 15s ease infinite;
            color: white;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .dashboard-container{
            text-align: center;
            background: rgba(255, 255, 255, 0.15);
            padding: 50px;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            width: 80%;
            max-width: 900px;
        }
        h1{
            font-weight: 600;
            margin-bottom: 10px;
        }
        p{
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .card-container{
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .card{
            background: rgba(255, 255, 255, 0.25);
            width: 240px;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s ease-in-out;
            text-decoration: none;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card:hover{
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.35);
        }
        .icon{
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        footer{
            margin-top: 30px;
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <h1>Welcome to Student Information System</h1>
    <p>Select a module to manage data:</p>

    <div class="card-container">
        <a href="students.php" class="card">
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
            <h3>Manage Students</h3>
        </a>
        <a href="courses.php" class="card">
            <div class="icon"><i class="fas fa-book"></i></div>
            <h3>Manage Courses</h3>
        </a>
        <!-- Future modules can be added here -->
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> Student Information System | All Rights Reserved
    </footer>
</div>

</body>
</html>
