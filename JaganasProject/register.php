<?php
session_start();
require_once 'conn.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $fname = trim($_POST['fname'] ?? '');
    $mname = trim($_POST['mname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $age = intval($_POST['age'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($username) || empty($fname) || empty($lname) || empty($gender) || empty($age) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($age < 1 || $age > 120) {
        $error = 'Please enter a valid age (1-120).';
    } else {
        $check_sql = "SELECT userID FROM users WHERE username = ? OR email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $error = 'Username or email already exists.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (username, fname, mname, lname, gender, age, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("sssssiss", $username, $fname, $mname, $lname, $gender, $age, $email, $hashed_password);
            
            if ($insert_stmt->execute()) {
                $success = '✅ Registration successful! You can now login.';
                $_POST = array();
            } else {
                $error = 'Registration failed: ' . $conn->error;
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Disease Prediction System</title>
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
    
    <!-- Registration Form -->
    <div class="register-container">
        <div class="register-header">
            <h1>Create Account</h1>
            <p>Weather Disease Prediction System</p>
        </div>
        
        <div class="register-body">
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label class="required">Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="required">Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="required">First Name</label>
                        <input type="text" name="fname" value="<?php echo htmlspecialchars($_POST['fname'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="mname" value="<?php echo htmlspecialchars($_POST['mname'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="required">Last Name</label>
                        <input type="text" name="lname" value="<?php echo htmlspecialchars($_POST['lname'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="required">Gender</label>
                        <select name="gender" required>
                            <option value="">Select</option>
                            <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="required">Age</label>
                        <input type="number" name="age" min="1" max="120" value="<?php echo htmlspecialchars($_POST['age'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group"></div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="required">Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label class="required">Confirm Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-register">Register Now</button>
            </form>
            
            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>
    
    <script src="weather.js"></script>
</body>
</html>