import cv2
import face_recognition
import os
import logging
import requests
import numpy as np
from flask import Flask, render_template_string, Response, jsonify
import mysql.connector

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

app = Flask(__name__)

# Database connection configuration
db_config = {
    'host': 'localhost',
    'database': 'couvoiturage',
    'user': 'root',
    'password': ''
}

# Cache for face encodings
face_cache = None

def validate_user_id(user_id):
    try:
        conn = mysql.connector.connect(**db_config)
        cursor = conn.cursor()
        cursor.execute("SELECT id_utilisateur FROM utilisateur WHERE id_utilisateur = %s", (user_id,))
        result = cursor.fetchone()
        cursor.close()
        conn.close()
        logger.info(f"Validated user_id {user_id}: {'Valid' if result else 'Not found'}")
        return result is not None
    except Exception as e:
        logger.error(f"Error validating user_id {user_id}: {str(e)}")
        return False

def load_faces():
    global face_cache
    if face_cache is not None:
        return face_cache

    known_encodings = []
    known_names = []
    faces_dir = "C:/xampp/htdocs/Carpooler/html/face_rec/faces"
    if not os.path.exists(faces_dir):
        logger.error(f"Faces directory {faces_dir} does not exist")
        return [], []

    for filename in os.listdir(faces_dir):
        if filename.endswith((".jpg", ".png", ".jpeg")):
            user_id = os.path.splitext(filename)[0]
            logger.info(f"Processing image: {filename}, extracted user_id: {user_id}")
            if not validate_user_id(user_id):
                logger.warning(f"Skipping {filename}: User ID {user_id} not found in database")
                continue
            path = os.path.join(faces_dir, filename)
            image = face_recognition.load_image_file(path)
            encodings = face_recognition.face_encodings(image, model="large")
            if encodings:
                known_encodings.append(encodings[0])
                known_names.append(user_id)
                logger.info(f"Successfully loaded face encoding for {user_id} from {path}")
            else:
                logger.error(f"Skipping {filename}: No face detected in reference image")

    face_cache = (known_encodings, known_names)
    logger.info(f"Loaded {len(known_encodings)} known faces")
    return face_cache

known_encodings, known_names = load_faces()

match_detected = {"status": False, "match_id": None, "confirmed": False}

def generate_frames():
    cap = cv2.VideoCapture(0)
    if not cap.isOpened():
        logger.error("Failed to open webcam")
        yield (b'--frame\r\n'
               b'Content-Type: text/html\r\n\r\n'
               b'<p style="color:red;">Error: Unable to access webcam. Please check permissions.</p>\r\n')
        return

    while True:
        success, frame = cap.read()
        if not success:
            logger.error("Failed to read frame from webcam")
            break

        rgb_frame = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)

        face_locations = face_recognition.face_locations(rgb_frame)
        face_encodings = face_recognition.face_encodings(rgb_frame, face_locations)

        logger.info(f"Detected {len(face_locations)} faces in frame")
        for (top, right, bottom, left), face_encoding in zip(face_locations, face_encodings):
            logger.info(f"Comparing face encoding with {len(known_encodings)} known encodings")
            if not known_encodings:
                logger.warning("No known encodings to compare against")
                continue

            face_distances = face_recognition.face_distance(known_encodings, face_encoding)
            logger.info(f"Face distances: {face_distances}")

            matches = face_recognition.compare_faces(known_encodings, face_encoding, tolerance=0.7)
            name = "Unknown"

            if True in matches:
                index = matches.index(True)
                name = known_names[index]
                match_detected["status"] = True
                match_detected["match_id"] = name
                match_detected["confirmed"] = True
                logger.info(f"Face match detected: {name}, setting match_detected to {match_detected}")
            else:
                logger.info(f"No match found for detected face. Matches: {matches}, Distance tolerance: 0.7")
                if face_distances.size > 0:
                    best_match_distance = np.min(face_distances)
                    logger.info(f"Best match distance: {best_match_distance}")

            cv2.rectangle(frame, (left, top), (right, bottom), (0, 0, 255), 2)
            cv2.putText(frame, name, (left, top - 10), cv2.FONT_HERSHEY_SIMPLEX, 0.9, (0, 0, 255), 2)

        ret, buffer = cv2.imencode('.jpg', frame)
        frame = buffer.tobytes()

        yield (b'--frame\r\n'
               b'Content-Type: image/jpeg\r\n\r\n' + frame + b'\r\n')

    cap.release()

@app.route('/')
def index():
    return render_template_string("""
    <!DOCTYPE html>
    <html>
    <head>
        <title>Face Recognition</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; }
            .error { color: red; font-size: 18px; }
            button { padding: 10px 20px; font-size: 16px; cursor: pointer; }
        </style>
    </head>
    <body>
        <h1>Face Recognition</h1>
        <button onclick="startRecognition()">Start Face Recognition</button>
        <br><br>
        <img id="stream" src="" style="width:640px; display:none;" />

        <script>
            let redirected = false;

            function startRecognition() {
                document.getElementById('stream').src = "/video";
                document.getElementById('stream').style.display = "block";

                const interval = setInterval(() => {
                    fetch('/check_match')
                        .then(response => response.json())
                        .then(data => {
                            console.log('Check match response:', data);
                            if (data.match && !redirected) {
                                redirected = true;
                                clearInterval(interval);
                                window.opener.postMessage({ match: true, match_id: data.match_id }, 'http://localhost/Carpooler/html/01_landing_page.php');
                                window.close();
                            } else if (!data.match && !redirected) {
                                setTimeout(() => {
                                    if (!redirected) {
                                        redirected = true;
                                        clearInterval(interval);
                                        window.opener.postMessage({ match: false }, 'http://localhost/Carpooler/html/sign-up.php');
                                        window.close();
                                    }
                                }, 5000);
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching match:', error);
                            showError('Error communicating with server');
                        });
                }, 1000);
            }

            function showError(message) {
                const msg = document.createElement("p");
                msg.textContent = message;
                msg.className = "error";
                document.body.appendChild(msg);
            }
        </script>
    </body>
    </html>
    """)

@app.route('/video')
def video():
    return Response(generate_frames(), mimetype='multipart/x-mixed-replace; boundary=frame')

@app.route('/check_match')
def check_match():
    logger.info(f"Check match called: {match_detected}")
    if match_detected["status"] and match_detected["confirmed"]:
        logger.info(f"Match confirmed for user ID: {match_detected['match_id']}")
        try:
            response = requests.post(
                "http://localhost/Carpooler/html/face_rec/authenticate_face.php",
                data={"user_id": match_detected["match_id"]},
                timeout=5
            )
            response_data = response.json()
            logger.info(f"Authentication response: {response_data}")
            if response_data.get("success"):
                logger.info(f"Authentication successful, returning match: true")
                return jsonify({
                    "match": True,
                    "match_id": match_detected["match_id"],
                    "redirect": response_data.get("redirect", "http://localhost/Carpooler/html/01_landing_page.php")
                })
            else:
                logger.error(f"Authentication failed: {response_data.get('error')}")
                return jsonify({
                    "match": True,
                    "match_id": match_detected["match_id"],
                    "redirect": "http://localhost/Carpooler/html/01_landing_page.php"
                })
        except Exception as e:
            logger.error(f"Error contacting authenticate_face.php: {str(e)}")
            return jsonify({
                "match": True,
                "match_id": match_detected["match_id"],
                "redirect": "http://localhost/Carpooler/html/01_landing_page.php"
            })
    logger.info("No match detected, returning match: false")
    return jsonify({"match": False, "match_id": None})

@app.route('/reset_match')
def reset_match():
    global match_detected
    match_detected = {"status": False, "match_id": None, "confirmed": False}
    logger.info("Match state reset")
    return jsonify({"status": "reset"}) 

if __name__ == '__main__':
    app.run(debug=True, port=5000)