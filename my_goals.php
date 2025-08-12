<?php
// Start the session
session_start();

// Include the database connection file
require_once 'config/db.php';

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}

// --- Fetch User's Goals and Skills from Database ---
$user_id = $_SESSION["id"];
$current_skills = "N/A";
$learning_goals = "No goals defined yet. Click 'Define New Goal' to get started!";
$time_commitment = "Not set";

$sql_fetch_goals = "SELECT current_skills, learning_goals, time_commitment FROM user_goals WHERE user_id = ?";

if ($stmt_goals = $conn->prepare($sql_fetch_goals)) {
    $stmt_goals->bind_param("i", $user_id);
    if ($stmt_goals->execute()) {
        $stmt_goals->bind_result($db_skills, $db_goals, $db_time_commitment);
        if ($stmt_goals->fetch()) {
            $current_skills = !empty($db_skills) ? htmlspecialchars($db_skills) : "N/A";
            $learning_goals = !empty($db_goals) ? nl2br(htmlspecialchars($db_goals)) : "No goals defined yet. Click 'Define New Goal' to get started!";
            $time_commitment = !empty($db_time_commitment) ? htmlspecialchars(str_replace('_', ' ', $db_time_commitment)) : "Not set";
        }
    }
    $stmt_goals->close();
} else {
    error_log("Failed to prepare statement for fetching user goals on my_goals.php: " . $conn->error);
}

// Close database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Goals - Learnify</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body data-user-skills="<?php echo htmlspecialchars($current_skills); ?>"
      data-user-goals="<?php echo htmlspecialchars(str_replace('<br />', "\n", $learning_goals)); ?>"
      data-user-time-commitment="<?php echo htmlspecialchars($time_commitment); ?>">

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
                    <li><a href="my_goals.php" class="active"><i class="fas fa-bullseye"></i> My Goals</a></li> <li><a href="progress_details.php"><i class="fas fa-chart-line"></i> Progress Details</a></li>
                    <li><a href="discover_courses.php"><i class="fas fa-book-open"></i> Discover Courses</a></li>
                    <li><a href="help.php"><i class="fas fa-question-circle"></i> Help</a></li>
                </ul>
            </nav>
        </aside>

        <section class="dashboard-content">
            <h1>Your Learning Goals</h1>

            <div class="current-path-section">
                <div class="path-items-grid" style="grid-template-columns: 1fr;">
                    <div class="path-item user-defined-goals">
                        <h4>My Primary Learning Goal</h4>
                        <p><strong>Goals:</strong> <?php echo $learning_goals; ?></p>
                        <p><strong>Skills I'm Building:</strong> <?php echo $current_skills; ?></p>
                        <p><strong>Time Commitment:</strong> <?php echo $time_commitment; ?></p>
                        <a href="#" class="btn btn-primary define-new-goal-btn">Edit My Goals</a>
                    </div>
                    </div>
            </div>

            <div class="dashboard-section" style="margin-top: 40px;">
                <h2>Goal-Aligned Recommendations</h2>
                <p>Based on your goals, here are some recommended courses and resources:</p>
                <div class="path-items-grid">
                    <div class="path-item recommended-course">
                        <h4>Course: Advanced Python for Data Science</h4>
                        <p>Deepen your Python skills with advanced topics relevant to data analysis and machine learning.</p>
                        <a href="#" class="btn btn-signup btn-small">View Course</a>
                    </div>
                     <div class="path-item recommended-course">
                        <h4>Resource: Online Machine Learning Textbook</h4>
                        <p>A comprehensive guide to machine learning algorithms and concepts, perfect for your goals.</p>
                        <a href="#" class="btn btn-primary btn-small">Access Resource</a>
                    </div>
                </div>
            </div>

            <div class="dashboard-section" style="margin-top: 40px;">
                <h2>Past Goals & Achievements</h2>
                <p>Review your completed goals and celebrated achievements.</p>
                <div class="activity-items-grid" style="grid-template-columns: 1fr;">
                    <div class="activity-item">
                        <i class="fas fa-check-circle activity-icon"></i>
                        <p>Completed goal: "Learn basic web development (HTML, CSS, JS)"</p>
                        <span class="activity-date">2 months ago</span>
                    </div>
                     <div class="activity-item">
                        <i class="fas fa-trophy activity-icon"></i>
                        <p>Achieved "Certified Web Developer" badge!</p>
                        <span class="activity-date">1 month ago</span>
                    </div>
                </div>
            </div>

        </section>
    </main>

    <footer>
        <p>&copy; 2025 Learnify. All rights reserved.</p>
    </footer>

<div id="goalsSkillsModal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>Define Your Learning Journey</h2>
        <form action="save_goals_skills.php" method="POST" id="goalsSkillsForm">
            <div class="form-group">
                <label for="current-skills">Your Current Skills:</label>
                <input type="text" id="current-skills" name="skills" placeholder="e.g., Python, HTML, SQL (comma-separated)">
                <small>Enter skills you currently have, separated by commas.</small>
            </div>

            <div class="form-group">
                <label for="learning-goals">Your Learning Goals:</label>
                <textarea id="learning-goals" name="goals" rows="4" placeholder="e.g., Learn Machine Learning basics, Build a React app, Master data analysis with Python."></textarea>
                <small>What do you want to achieve with Learnify?</small>
            </div>

            <div class="form-group">
                <label for="time-commitment">Available Time Commitment:</label>
                <select id="time-commitment" name="time_commitment" required>
                    <option value="">-- Select --</option>
                    <option value="flexible">Flexible</option>
                    <option value="1-2_hours_daily">1-2 hours / day</option>
                    <option value="3-5_hours_daily">3-5 hours / day</option>
                    <option value="less_than_5_hours_weekly">Less than 5 hours / week</option>
                    <option value="5-10_hours_weekly">5-10 hours / week</option>
                    <option value="more_than_10_hours_weekly">More than 10 hours / week</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Save My Learning Plan</button>
        </form>
    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>