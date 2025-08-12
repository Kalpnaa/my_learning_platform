<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress Details - Learnify</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <header class="main-header logged-in-header">
        <div class="logo"><h1><a href="dashboard.php">Learnify</a></h1></div>
        <nav class="user-nav">
            <span class="user-greeting">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</span>
            <a href="settings.php" class="nav-item"><i class="fas fa-cog"></i> Settings</a>
            <a href="logout.php" class="nav-item btn btn-signup">Log Out</a>
        </nav>
    </header>
    <main class="dashboard-main">
        <aside class="sidebar">
            <div class="user-profile">
                <img src="images/user-avatar.png" alt="User Avatar" class="avatar">
                <h3>Welcome Back, <span class="user-name-display"><?php echo htmlspecialchars($_SESSION["username"]); ?>!</span></h3>
                <p class="user-level">Level: Explorer</p>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="#" class="define-new-goal-btn"><i class="fas fa-bullseye"></i> My Goals</a></li>
                    <li><a href="progress_details.php" class="active"><i class="fas fa-chart-line"></i> Progress Details</a></li>
                    <li><a href="discover_courses.php"><i class="fas fa-book-open"></i> Discover Courses</a></li>
                    <li><a href="help.php"><i class="fas fa-question-circle"></i> Help</a></li>
                </ul>
            </nav>
        </aside>
        <section class="dashboard-content">
            <h1>Your Progress Details</h1>
            <p>This page will show detailed charts and statistics about your learning progress. (Under Construction)</p>
            </section>
    </main>
    <footer><p>&copy; 2025 Learnify. All rights reserved.</p></footer>
    <script src="js/script.js"></script>
</body>
</html>