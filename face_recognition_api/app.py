from flask import Flask, request, jsonify
from deepface import DeepFace
import base64
import cv2
import numpy as np
import os

app = Flask(__name__)

# Ruta a la carpeta con fotos de votantes registrados
VOTANTES_DIR = "votantes"

# Cargar las imágenes de referencia y sus embeddings en un dict
# Esto mejora rendimiento porque no se calcula cada vez
def cargar_referencias():
    referencias = {}
    for filename in os.listdir(VOTANTES_DIR):
        if filename.lower().endswith((".jpg", ".jpeg", ".png")):
            path = os.path.join(VOTANTES_DIR, filename)
            try:
                # Calculamos el embedding con DeepFace
                embedding = DeepFace.represent(path, enforce_detection=False)[0]["embedding"]
                nombre = os.path.splitext(filename)[0]
                referencias[nombre] = embedding
                print(f"Cargado {nombre}")
            except Exception as e:
                print(f"Error cargando {filename}: {e}")
    return referencias

referencias = cargar_referencias()
@app.route('/', methods=['GET'])
def home():
    return jsonify({"message": "API de reconocimiento facial con DeepFace está activa."})
@app.route('/verificar-rostro', methods=['POST'])

def verificar_rostro():
    data = request.json
    imagen_base64 = data.get('imagen')

    if not imagen_base64:
        return jsonify({"error": "No se envió imagen"}), 400

    # Decodificar base64
    header, encoded = imagen_base64.split(",", 1) if "," in imagen_base64 else ("", imagen_base64)
    img_data = base64.b64decode(encoded)

    # Convertir a imagen OpenCV
    nparr = np.frombuffer(img_data, np.uint8)
    img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)

    if img is None:
        return jsonify({"error": "Imagen inválida"}), 400

    try:
        # Obtener embedding de la imagen enviada
        resultado = DeepFace.represent(img, enforce_detection=False)[0]
        embedding_nuevo = resultado["embedding"]
        print("Embedding recibido:", embedding_nuevo[:5])  # mostramos solo una parte del vector
    except Exception as e:
        return jsonify({"error": f"No se detectó rostro: {str(e)}"}), 400

    # Buscar coincidencias con las referencias
    umbral = 0.4  # Threshold de similitud, ajustar según pruebas
    for nombre, embedding_ref in referencias.items():
        distancia = np.linalg.norm(np.array(embedding_ref) - np.array(embedding_nuevo))
        if distancia < umbral:
            return jsonify({"success": True, "nombre": nombre})

    return jsonify({"success": False, "message": "No se reconoció el rostro"})

if __name__ == '__main__':
    app.run(port=5000, debug=True)
