from flask import Flask, request, jsonify
import pandas as pd
from sklearn.ensemble import IsolationForest
from sklearn.preprocessing import StandardScaler
import mysql.connector
from datetime import datetime, timedelta
import logging

app = Flask(__name__)

# Configuration des logs
logging.basicConfig(level=logging.INFO, filename='api_log.log', filemode='a',
                    format='%(asctime)s - %(levelname)s - %(message)s')

# Connexion à la base de données
db_config = {
    'host': 'localhost',
    'user': 'root',
    'password': '',
    'database': 'covoiturage'
}

def fetch_user_activity():
    try:
        conn = mysql.connector.connect(**db_config)
        cursor = conn.cursor(dictionary=True)
        query = """
            SELECT 
                p.idUser,
                COUNT(*) as promotion_count,
                COALESCE(MINUTE(TIMEDIFF(MAX(p.dateDEB), MIN(p.dateDEB))) / NULLIF(COUNT(*) - 1, 0), 9999) as avg_interval_minutes,
                SUM(o.nbre_point) as total_points_spent
            FROM promotion p
            JOIN offre o ON p.idOffre = o.id_offre
            WHERE p.dateDEB >= %s
            GROUP BY p.idUser
        """
        cursor.execute(query, (datetime.now() - timedelta(days=1),))
        data = cursor.fetchall()
        logging.info(f"Data fetched for training: {data}")
        cursor.close()
        conn.close()
        return data
    except mysql.connector.Error as err:
        logging.error(f"Database error: {err}")
        return []

# Entraîner le modèle
def train_model():
    data = fetch_user_activity()
    if not data:
        logging.warning("No data available for training")
        return None, None
    
    df = pd.DataFrame(data)
    features = ['promotion_count', 'avg_interval_minutes', 'total_points_spent']
    X = df[features]
    
    # Normalisation
    scaler = StandardScaler()
    X_scaled = scaler.fit_transform(X)
    
    # Entraînement
    model = IsolationForest(contamination=0.001, random_state=42)  # Très strict
    model.fit(X_scaled)
    
    logging.info("Model trained successfully")
    return model, scaler

# Initialiser le modèle
model, scaler = train_model()

@app.route('/detect_anomaly', methods=['POST'])
def detect_anomaly():
    global model, scaler
    
    # Réentraîner le modèle pour refléter les nouvelles données
    model, scaler = train_model()
    
    if model is None or scaler is None:
        logging.error("Model not trained due to lack of data")
        return jsonify({'error': 'Model not trained'}), 500
    
    data = request.get_json()
    if not data:
        logging.error("No JSON data received")
        return jsonify({'error': 'No data provided'}), 400
    
    user_features = {
        'promotion_count': data.get('promotion_count', 0),
        'avg_interval_minutes': data.get('avg_interval_minutes', 9999),
        'total_points_spent': data.get('total_points_spent', 0)
    }
    logging.info(f"Received features for idUser={data.get('idUser')}: {user_features}")
    
    # Créer un DataFrame pour l'utilisateur
    df_user = pd.DataFrame([user_features])
    X_user = df_user[['promotion_count', 'avg_interval_minutes', 'total_points_spent']]
    X_user_scaled = scaler.transform(X_user)
    
    # Prédiction
    is_anomaly = model.predict(X_user_scaled)[0]
    anomaly_score = model.decision_function(X_user_scaled)[0]
    
    response = {
        'idUser': data.get('idUser'),
        'is_anomaly': int(is_anomaly),  # -1 pour anomalie, 1 pour normal
        'anomaly_score': float(anomaly_score)
    }
    logging.info(f"Prediction for idUser={data.get('idUser')}: {response}")
    
    return jsonify(response)

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)