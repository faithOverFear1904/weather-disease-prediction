<?php
session_start();
require_once 'conn.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$admin_check = $conn->query("SELECT is_admin FROM users WHERE userID = {$_SESSION['user_id']}");
$is_admin = $admin_check->fetch_assoc()['is_admin'] ?? 0;
if (!$is_admin) {
    die("Access denied. You are not an administrator.");
}
$predictions = $conn->query("
    SELECT p.*, u.username, u.fname, u.lname 
    FROM predictions p 
    JOIN users u ON p.user_id = u.userID 
    ORDER BY p.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #667eea; color: white; }
        .container { max-width: 1400px; margin: 20px auto; padding: 20px; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logout-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Admin Dashboard</h2>
        <div class="user-info">
            <span>Admin: <?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
            <a href="dashboard.php">User Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    <div class="container">
        <h2>All Predictions</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>User</th><th>Age</th><th>Gender</th><th>Temp (°C)</th><th>Humidity (%)</th><th>Wind (km/h)</th><th>Predicted Disease</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php while ($row = $predictions->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['prediction_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                    <td><?php echo $row['temperature']; ?></td>
                    <td><?php echo $row['humidity'] * 100; ?></td>
                    <td><?php echo $row['wind_speed']; ?></td>
                    <td><?php echo htmlspecialchars($row['predicted_disease']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>