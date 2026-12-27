import base64
import os
from contextlib import asynccontextmanager
from typing import Optional

from fastapi import FastAPI, File, HTTPException, Request, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel

from face_engine import FaceEngine

engine: Optional[FaceEngine] = None


@asynccontextmanager
async def lifespan(app: FastAPI):
    global engine
    engine = FaceEngine()
    try:
        count = engine.reload_faces()
        print(f"[FaceService] Loaded {count} face profiles from MySQL.")
    except Exception as exc:
        print(f"[FaceService] Warning: could not load initial faces ({exc}).")
    yield


app = FastAPI(
    title="SMKN 1 Trimurjo Face Recognition Service",
    version="1.0.0",
    lifespan=lifespan,
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


class Base64ImageRequest(BaseModel):
    image_base64: str


async def _extract_image_bytes(request: Request, file: Optional[UploadFile]) -> bytes:
    if file is not None:
        return await file.read()

    content_type = request.headers.get("content-type", "")
    if "application/json" in content_type:
        body = await request.json()
        b64 = body.get("image_base64", "")
        if "," in b64:
            b64 = b64.split(",", 1)[1]
        if not b64:
            raise HTTPException(status_code=422, detail="Field image_base64 kosong.")
        return base64.b64decode(b64)

    raise HTTPException(status_code=422, detail="Kirim file gambar atau JSON image_base64.")


@app.get("/health")
def health_check():
    loaded = len(engine._profiles) if engine else 0
    return {"status": "ok", "loaded_profiles": loaded}


@app.post("/api/face/extract")
async def extract_face(request: Request, file: Optional[UploadFile] = File(default=None)):
    if engine is None:
        raise HTTPException(status_code=503, detail="Face engine belum siap.")
    try:
        img_bytes = await _extract_image_bytes(request, file)
        embedding = engine.extract_embedding(img_bytes)
        return {"success": True, "embedding": embedding, "dim": len(embedding)}
    except ValueError as exc:
        raise HTTPException(status_code=422, detail=str(exc))
    except Exception as exc:
        raise HTTPException(status_code=500, detail=f"Gagal memproses gambar: {exc}")


@app.post("/api/face/recognize")
async def recognize_face(request: Request, file: Optional[UploadFile] = File(default=None)):
    if engine is None:
        raise HTTPException(status_code=503, detail="Face engine belum siap.")
    threshold = float(os.getenv("FACE_THRESHOLD", "0.45"))
    try:
        img_bytes = await _extract_image_bytes(request, file)
        result = engine.recognize_face(img_bytes, threshold=threshold)
        return {"success": True, **result}
    except ValueError as exc:
        raise HTTPException(status_code=422, detail=str(exc))
    except Exception as exc:
        raise HTTPException(status_code=500, detail=f"Gagal mengenali wajah: {exc}")


@app.post("/api/face/reload")
def reload_faces():
    if engine is None:
        raise HTTPException(status_code=503, detail="Face engine belum siap.")
    try:
        count = engine.reload_faces()
        return {"success": True, "loaded_profiles": count}
    except Exception as exc:
        raise HTTPException(status_code=500, detail=f"Gagal memuat ulang data wajah: {exc}")
