import cv2
import sys
import os

username = sys.argv[1]

if not os.path.exists("faces"):
    os.makedirs("faces")

cap = cv2.VideoCapture(0)
print("Capturing face. Press 's' to save.")

while True:
    ret, frame = cap.read()
    cv2.imshow("Sign-Up - Press 's'", frame)

    if cv2.waitKey(1) & 0xFF == ord('s'):
        cv2.imwrite(f"faces/{username}.jpg", frame)
        break

cap.release()
cv2.destroyAllWindows()