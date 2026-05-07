<?php
function get_weather_data($city = 'Manila') {
    $api_key = 'YOUR_OPENWEATHER_API_KEY'; // Replace with your real API key from OpenWeatherMap
    $url = "http://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&units=metric&appid=" . $api_key;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    if (isset($data['main'])) {
        return [
            'temperature' => $data['main']['temp'],
            'humidity' => $data['main']['humidity'] / 100,  // Convert to 0-1 scale (your dataset uses 0.xx)
            'wind_speed' => $data['wind']['speed'],
            'weather_type' => $data['weather'][0]['main']
        ];
    } else {
        return null;
    }
}
?>