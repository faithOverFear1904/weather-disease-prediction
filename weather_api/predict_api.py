from flask import Flask, request, jsonify
from flask_cors import CORS
import pickle
import numpy as np
import os

app = Flask(__name__)
CORS(app)

# Get the directory where this script is located
script_dir = os.path.dirname(os.path.abspath(__file__))

# Build absolute paths to the model files
model_path = os.path.join(script_dir, 'best_model.pkl')
le_path = os.path.join(script_dir, 'label_encoder.pkl')
features_path = os.path.join(script_dir, 'feature_names.pkl')

# Load model and label encoder
model = pickle.load(open(model_path, 'rb'))
le = pickle.load(open(le_path, 'rb'))

# Load full feature list (including engineered columns)
with open(features_path, 'rb') as f:
    all_feature_names = pickle.load(f)

# Identify raw features (everything except the 3 engineered ones)
# IMPORTANT: use the exact names as saved in feature_names.pkl (they contain underscores)
engineered = {'Temp_Humidity', 'Temp_Wind', 'Humidity_Wind'}
raw_features = [f for f in all_feature_names if f not in engineered]

print("Model loaded. Raw features count:", len(raw_features))

@app.route('/predict', methods=['POST'])
def predict():
    data = request.get_json()

    # 1. Extract raw feature values in the correct order
    raw_values = []
    for col in raw_features:
        raw_values.append(data.get(col, 0))

    # 2. Get weather values to compute interactions
    temp = data.get('Temperature (C)', 0)
    hum = data.get('Humidity', 0)
    wind = data.get('Wind Speed (km/h)', 0)

    # 3. Compute engineered features (same names as in training)
    temp_humidity = temp * hum
    temp_wind = temp * wind
    humidity_wind = hum * wind

    # 4. Build full input array in the exact same order as training
    full_values = raw_values + [temp_humidity, temp_wind, humidity_wind]

    # 5. Predict
    X_input = np.array([full_values])
    pred_num = model.predict(X_input)[0]
    disease = le.inverse_transform([pred_num])[0]

    return jsonify({'prognosis': disease})

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)