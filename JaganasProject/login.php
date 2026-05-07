<?php
session_start();
require_once 'conn.php';

$error = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password.';
    } else {
        $sql = "SELECT userID, username, fname, lname, email, password FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['userID'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fname'] . ' ' . $user['lname'];
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Weather Disease Prediction System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="weather-bg.css">
</head>
<body>
    <!-- Animated Weather Background -->
    <div class="weather-bg weather-sunny"></div>
    
    <!-- Weather Sidebar - Top Left -->
    <div id="weatherSidebar" class="weather-sidebar expanded">
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
        <div class="weather-icons">
            <button class="weather-icon-btn" data-weather="sunny" onclick="changeWeather('sunny')">
                <span class="weather-emoji">☀️</span>
                <span class="weather-name">Sunny</span>
            </button>
            <button class="weather-icon-btn" data-weather="cloudy" onclick="changeWeather('cloudy')">
                <span class="weather-emoji">☁️</span>
                <span class="weather-name">Cloudy</span>
            </button>
            <button class="weather-icon-btn" data-weather="rainy" onclick="changeWeather('rainy')">
                <span class="weather-emoji">🌧️</span>
                <span class="weather-name">Rainy</span>
            </button>
            <button class="weather-icon-btn" data-weather="windy" onclick="changeWeather('windy')">
                <span class="weather-emoji">💨</span>
                <span class="weather-name">Windy</span>
            </button>
            <button class="weather-icon-btn" data-weather="cold" onclick="changeWeather('cold')">
                <span class="weather-emoji">❄️</span>
                <span class="weather-name">Cold</span>
            </button>
            <button class="weather-icon-btn" data-weather="thunder" onclick="changeWeather('thunder')">
                <span class="weather-emoji">⛈️</span>
                <span class="weather-name">Thunder</span>
            </button>
            <button class="weather-icon-btn" data-weather="storm" onclick="changeWeather('storm')">
                <span class="weather-emoji">🌪️</span>
                <span class="weather-name">Storm</span>
            </button>
            <button class="weather-icon-btn" data-weather="snow" onclick="changeWeather('snow')">
                <span class="weather-emoji">🌨️</span>
                <span class="weather-name">Snow</span>
            </button>
        </div>
    </div>
    
    <!-- City Skyline -->
    <div class="city-skyline">
        <div class="city-building building-1"><div class="building-window" style="top: 15px; left: 8px;"></div><div class="building-window" style="top: 30px; left: 8px;"></div></div>
        <div class="city-building building-2"><div class="building-window" style="top: 20px; left: 12px;"></div><div class="building-window" style="top: 45px; left: 12px;"></div><div class="building-window" style="top: 60px; left: 12px;"></div></div>
        <div class="city-building building-3"><div class="building-window" style="top: 15px; left: 10px;"></div><div class="building-window" style="top: 35px; left: 10px;"></div></div>
        <div class="city-building building-4"><div class="building-window" style="top: 25px; left: 18px;"></div><div class="building-window" style="top: 50px; left: 18px;"></div><div class="building-window" style="top: 75px; left: 18px;"></div></div>
        <div class="city-building building-5"><div class="building-window" style="top: 18px; left: 12px;"></div><div class="building-window" style="top: 40px; left: 12px;"></div></div>
        <div class="city-building building-6"><div class="building-window" style="top: 22px; left: 16px;"></div><div class="building-window" style="top: 48px; left: 16px;"></div><div class="building-window" style="top: 68px; left: 16px;"></div></div>
        <div class="city-building building-7"><div class="building-window" style="top: 15px; left: 12px;"></div><div class="building-window" style="top: 35px; left: 12px;"></div></div>
        <div class="city-building building-8"><div class="building-window" style="top: 28px; left: 20px;"></div><div class="building-window" style="top: 55px; left: 20px;"></div><div class="building-window" style="top: 82px; left: 20px;"></div></div>
        <div class="city-building building-9"><div class="building-window" style="top: 20px; left: 14px;"></div><div class="building-window" style="top: 45px; left: 14px;"></div></div>
        <div class="city-building building-10"><div class="building-window" style="top: 12px; left: 10px;"></div><div class="building-window" style="top: 28px; left: 10px;"></div></div>
        <div class="city-building building-11"><div class="building-window" style="top: 24px; left: 16px;"></div><div class="building-window" style="top: 52px; left: 16px;"></div><div class="building-window" style="top: 72px; left: 16px;"></div></div>
        <div class="city-building building-12"><div class="building-window" style="top: 18px; left: 12px;"></div><div class="building-window" style="top: 42px; left: 12px;"></div></div>
        <div class="city-building building-13"><div class="building-window" style="top: 30px; left: 19px;"></div><div class="building-window" style="top: 58px; left: 19px;"></div><div class="building-window" style="top: 85px; left: 19px;"></div></div>
        <div class="city-building building-14"><div class="building-window" style="top: 16px; left: 12px;"></div><div class="building-window" style="top: 38px; left: 12px;"></div></div>
        <div class="city-building building-15"><div class="building-window" style="top: 22px; left: 14px;"></div><div class="building-window" style="top: 48px; left: 14px;"></div></div>
        <div class="city-building building-16"><div class="building-window" style="top: 12px; left: 10px;"></div><div class="building-window" style="top: 28px; left: 10px;"></div></div>
        <div class="city-building building-17"><div class="building-window" style="top: 18px; left: 12px;"></div><div class="building-window" style="top: 42px; left: 12px;"></div></div>
    </div>
    <div class="city-reflection"></div>
    
    <!-- Login Form -->
    <div class="login-container">
        <div class="login-header">
            <h1>Welcome Back</h1>
            <p>Login to access the Weather Disease Prediction System</p>
        </div>
        
        <div class="login-body">
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="required">Username or Email</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="required">Password</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn-login">Login</button>
            </form>
            
            <div class="register-link">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        </div>
    </div>
    
    <script src="weather.js"></script>
</body>
</html>