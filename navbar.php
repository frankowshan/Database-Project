<!-- navbar.php -->
<style>
    body { 
        margin: 0; 
        font-family: 'Segoe UI', sans-serif; 
        background: linear-gradient(135deg, #7b4397, #9c27b0);
        background-attachment: fixed;
    }

    .navbar-container {
        max-width: 1100px;
        margin: 20px auto;
        padding: 0 20px;
    }

    .navbar {
        display: flex;
        justify-content: center;
        background: linear-gradient(to right, #6a11cb, #8e2de2);
        padding: 12px 0;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .navbar a {
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 16px;
        margin: 0 25px;
        padding: 10px 15px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .navbar a:hover,
    .navbar a.active {
        background-color: rgba(255,255,255,0.15);
        backdrop-filter: blur(4px);
    }
</style>

<div class="navbar-container">
    <div class="navbar">
        <a href="students.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : ''; ?>">Student Information</a>
        <a href="courses.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'courses.php' ? 'active' : ''; ?>">Courses</a>
    </div>
</div>
