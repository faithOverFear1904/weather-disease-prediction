<?php
session_start();
require_once 'conn.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE userID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$is_admin = isset($user['is_admin']) ? $user['is_admin'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Weather Disease Prediction System</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="navbar">
        <h2>🌤️ Weather Disease Prediction System</h2>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="welcome-card">
            <h1>Welcome to Your Dashboard</h1>
            <p>This system helps predict weather-related diseases based on symptoms, weather conditions, and your profile.</p>
        </div>
        <div class="info-grid">
            <div class="info-card">
                <h3>👤 Your Profile Information</h3>
                <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['userID']); ?></p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['fname'] . ' ' . ($user['mname'] ?? '') . ' ' . $user['lname']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
                <p><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?></p>
                <p><strong>Registered:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
            </div>
            <div class="info-card">
                <h3>📊 System Features</h3>
                <p>• Disease Prediction based on symptoms and weather</p>
                <p>• Patient history tracking</p>
                <p>• User management system</p>
                <p>• Admin dashboard for predictions</p>
            </div>
            <div class="info-card">
                <h3>🔮 Disease Prediction</h3>
                <p>Fill in the symptom checklist and current weather to get an instant disease prediction.</p>
                <p><a href="predict.php" style="display: inline-block; margin-top: 10px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none;">Go to Prediction Page →</a></p>
            </div>
            <?php if ($is_admin == 1): ?>
            <div class="info-card">
                <h3>👑 Admin Panel</h3>
                <p>View all prediction records submitted by users.</p>
                <p><a href="admin.php" style="display: inline-block; margin-top: 10px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none;">Go to Admin Panel →</a></p>
            </div>
            <?php endif; ?>
            <div class="info-card">
                <h3>🌡️ Common Weather-Related Diseases</h3>
                <p>• Influenza (Flu)</p>
                <p>• Dengue Fever</p>
                <p>• Heat Stroke</p>
                <p>• Sinusitis</p>
                <p>• Asthma Attacks</p>
                <p>• Migraine</p>
                <p>• Arthritis</p>
            </div>
        </div>
    </div>
</body>
</html>