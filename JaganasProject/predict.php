<?php
session_start();
require_once 'conn.php';

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_info = $conn->query("SELECT age, gender FROM users WHERE userID = $user_id")->fetch_assoc();
if (!$user_info) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
$age = $user_info['age'];
$gender = $user_info['gender'];

$error = '';
$prediction = '';

$symptom_cols = [
    'nausea', 'joint_pain', 'abdominal_pain', 'high_fever', 'chills', 'fatigue',
    'runny_nose', 'pain_behind_the_eyes', 'dizziness', 'headache', 'chest_pain',
    'vomiting', 'cough', 'shivering', 'asthma_history', 'high_cholesterol',
    'diabetes', 'obesity', 'hiv_aids', 'nasal_polyps', 'asthma', 'high_blood_pressure',
    'severe_headache', 'weakness', 'trouble_seeing', 'fever', 'body_aches',
    'sore_throat', 'sneezing', 'diarrhea', 'rapid_breathing', 'rapid_heart_rate',
    'pain_behind_eyes', 'swollen_glands', 'rashes', 'sinus_headache', 'facial_pain',
    'shortness_of_breath', 'reduced_smell_and_taste', 'skin_irritation', 'itchiness',
    'throbbing_headache', 'confusion', 'back_pain', 'knee_ache'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [];
    $input['Age'] = intval($_POST['age']);
    $gender_val = ($_POST['gender'] == 'Male') ? 1 : 0;
    $input['Gender'] = $gender_val;
    $input['Temperature (C)'] = floatval($_POST['temperature']);
    $input['Humidity'] = floatval($_POST['humidity']);
    $input['Wind Speed (km/h)'] = floatval($_POST['wind_speed']);
    foreach ($symptom_cols as $col) {
        $input[$col] = isset($_POST[$col]) ? 1 : 0;
    }

    $post_data = json_encode($input);
    $ch = curl_init('http://127.0.0.1:5000/predict');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    if ($curl_error) {
        $error = "cURL error: " . htmlspecialchars($curl_error);
    } elseif ($http_code == 200) {
        $result = json_decode($response, true);
        if (isset($result['prognosis'])) {
            $prediction = $result['prognosis'];
            $stmt = $conn->prepare("INSERT INTO predictions (user_id, age, gender, temperature, humidity, wind_speed, predicted_disease, weather_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $weather_type = 'Manual';
            $temp = $input['Temperature (C)'];
            $hum = $input['Humidity'];
            $wind = $input['Wind Speed (km/h)'];
            $gender_str = ($gender_val == 1) ? 'Male' : 'Female';
            $stmt->bind_param("iisddsss", $user_id, $age, $gender_str, $temp, $hum, $wind, $prediction, $weather_type);
            $stmt->execute();
            $stmt->close();
        } else {
            $error = "Invalid response from API.";
        }
    } else {
        $error = "HTTP error $http_code. Make sure Python API is running.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Disease Prediction</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        /* Additional CSS to fix checkbox alignment */
        .container {
            max-width: 1100px;
            width: 95%;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 8px 20px;
            margin-top: 10px;
        }
        .checkbox-group {
            margin: 0;
            white-space: nowrap;
        }
        .checkbox-group label {
            margin-left: 5px;
            font-weight: normal;
            cursor: pointer;
        }
        .grid-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        .result {
            background: #e8f0fe;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
        }
        .disease {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }
        .btn-predict {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 20px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .section-title {
            background: #f0f0f0;
            padding: 8px;
            margin: 15px 0 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        h2 {
            margin-top: 0;
        }
        @media (max-width: 768px) {
            .checkbox-grid {
                grid-template-columns: 1fr;
            }
            .grid-2col {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🌤️ Weather Disease Prediction System</h2>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
            <a href="dashboard.php" style="color:white; margin-right:15px;">Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    <div class="container">
        <h2>Disease Prediction</h2>
        <div class="info-text" style="background:#e7f3ff; padding:10px; border-radius:8px; margin-bottom:20px;">
            Your profile: Age <?php echo $age; ?> | Gender: <?php echo $gender; ?>
        </div>
        <form method="POST">
            <div class="grid-2col">
                <div><label>Temperature (°C)</label><input type="number" step="any" name="temperature" required placeholder="e.g., 25.5"></div>
                <div><label>Humidity (%)</label><input type="number" step="any" name="humidity" required placeholder="e.g., 65"></div>
                <div><label>Wind Speed (km/h)</label><input type="number" step="any" name="wind_speed" required placeholder="e.g., 12"></div>
            </div>
            <input type="hidden" name="age" value="<?php echo $age; ?>">
            <input type="hidden" name="gender" value="<?php echo $gender; ?>">

            <div class="section-title">Symptoms & Pre‑existing Conditions (check all that apply)</div>
            <div class="checkbox-grid">
                <?php foreach ($symptom_cols as $col): ?>
                <div class="checkbox-group">
                    <input type="checkbox" name="<?php echo $col; ?>" value="1" id="<?php echo $col; ?>">
                    <label for="<?php echo $col; ?>"><?php echo str_replace('_', ' ', ucfirst($col)); ?></label>
                </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn-predict">Predict Disease</button>
        </form>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($prediction): ?>
            <div class="result">
                <p>Based on the provided information:</p>
                <div class="disease">Predicted Disease: <?php echo htmlspecialchars($prediction); ?></div>
                <p>This is a prediction based on symptoms, weather, and your profile. Consult a doctor for medical advice.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>