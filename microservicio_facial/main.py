cat <<EOF > main.py
from fastapi import FastAPI, UploadFile, File
from deepface import DeepFace
import os

app = FastAPI()

@app.post("/verify")
async def verify_img(img1: UploadFile = File(...), img2: UploadFile = File(...)):
    with open("temp_ref.jpg", "wb") as f: f.write(await img1.read())
    with open("temp_web.jpg", "wb") as f: f.write(await img2.read())
    try:
        result = DeepFace.verify(
            img1_path = "temp_ref.jpg", 
            img2_path = "temp_web.jpg", 
            model_name = "Facenet",
            enforce_detection = False,
            distance_metric = "euclidean_l2"
        )
        return result
    except Exception as e:
        return {"error": str(e)}

@app.get("/")
def read_root():
    return {"status": "IA activa en Mac M4"}
EOF