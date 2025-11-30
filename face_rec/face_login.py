import face_recognition
import cv2
import os
import sys
import logging

# Configure logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

def process_image(image_path):
    try:
        # Load and preprocess image
        image = cv2.imread(image_path)
        if image is None:
            logger.error("Failed to load image")
            return None
            
        # Convert to RGB (face_recognition uses RGB)
        rgb_image = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
        
        # Enhance image quality
        rgb_image = cv2.GaussianBlur(rgb_image, (3, 3), 0)
        
        return rgb_image
    except Exception as e:
        logger.error(f"Image processing error: {str(e)}")
        return None

def main():
    if len(sys.argv) < 2:
        print("Error: No image path provided")
        sys.exit(1)

    img_path = sys.argv[1]
    logger.info(f"Processing image: {img_path}")

    # Process the input image
    unknown_img = process_image(img_path)
    if unknown_img is None:
        print("Error processing input image")
        sys.exit(1)

    try:
        # Detect faces with smaller tolerance for better detection
        unknown_encodings = face_recognition.face_encodings(unknown_img, model="large")
        if not unknown_encodings:
            print("No face detected in input image")
            sys.exit(1)
            
        if len(unknown_encodings) > 1:
            print("Multiple faces detected - please use single face image")
            sys.exit(1)
            
        unknown_enc = unknown_encodings[0]
    except Exception as e:
        logger.error(f"Face encoding error: {str(e)}")
        print("Error processing face")
        sys.exit(1)

    # Check faces directory (adjust path if needed)
    faces_dir = "C:/xampp/htdocs/Carpooler/html/face_rec/faces"
    if not os.path.exists(faces_dir):
        logger.error(f"{faces_dir} directory not found")
        print("Faces directory missing")
        sys.exit(1)

    # Compare with known faces
    for file in os.listdir(faces_dir):
        if file.lower().endswith((".jpg", ".jpeg", ".png")):
            file_path = os.path.join(faces_dir, file)
            try:
                known_img = face_recognition.load_image_file(file_path)
                known_encodings = face_recognition.face_encodings(known_img, model="large")
                
                if not known_encodings:
                    logger.warning(f"No face detected in {file}")
                    continue
                    
                known_enc = known_encodings[0]
                
                # Compare with more lenient tolerance (0.6 instead of default 0.5)
                matches = face_recognition.compare_faces(
                    [known_enc], 
                    unknown_enc, 
                    tolerance=0.6
                )
                
                # Get face distance for debugging
                face_distance = face_recognition.face_distance([known_enc], unknown_enc)[0]
                logger.info(f"Comparing with {file} - Distance: {face_distance:.4f}")
                
                if matches[0]:
                    user_id = os.path.splitext(file)[0]
                    logger.info(f"Match found: {user_id}")
                    print(user_id)
                    sys.exit(0)
                    
            except Exception as e:
                logger.error(f"Error processing {file}: {str(e)}")
                continue

    print("No match found")
    sys.exit(1)

if __name__ == "__main__":
    main()