import json
import os
import threading
from typing import Any, Dict, List, Optional, Tuple

import cv2
import mysql.connector
import numpy as np
from insightface.app import FaceAnalysis


class FaceEngine:
    """Engine pengenalan wajah berbasis InsightFace (buffalo_l) dengan cache embedding di RAM."""

    def __init__(self) -> None:
        self._lock = threading.RLock()
        self._profiles: List[Dict[str, Any]] = []
        self._matrix: Optional[np.ndarray] = None

        self.db_config = {
            "host": os.getenv("DB_HOST", "127.0.0.1"),
            "port": int(os.getenv("DB_PORT", "3306")),
            "user": os.getenv("DB_USERNAME", "root"),
            "password": os.getenv("DB_PASSWORD", ""),
            "database": os.getenv("DB_DATABASE", "smkn1_trimurjo_absensi"),
        }

        self.app = FaceAnalysis(
            name=os.getenv("INSIGHTFACE_MODEL", "buffalo_l"),
            providers=["CPUExecutionProvider"],
        )
        det_size = int(os.getenv("INSIGHTFACE_DET_SIZE", "320"))
        self.app.prepare(ctx_id=-1, det_size=(det_size, det_size))

    @staticmethod
    def _decode_image(image_bytes: bytes) -> np.ndarray:
        arr = np.frombuffer(image_bytes, dtype=np.uint8)
        img = cv2.imdecode(arr, cv2.IMREAD_COLOR)
        if img is None:
            raise ValueError("File gambar tidak valid atau rusak.")
        return img

    @staticmethod
    def _normalize(vec: np.ndarray) -> np.ndarray:
        norm = np.linalg.norm(vec)
        if norm == 0:
            return vec
        return vec / norm

    def reload_faces(self) -> int:
        """Memuat seluruh face_profiles aktif dari MySQL ke memori."""
        conn = mysql.connector.connect(**self.db_config)
        try:
            cursor = conn.cursor(dictionary=True)
            cursor.execute(
                """
                SELECT
                    fp.id AS profile_id,
                    fp.siswa_id,
                    s.nisn,
                    s.nama_lengkap,
                    k.nama_kelas,
                    fp.embedding
                FROM face_profiles fp
                INNER JOIN siswa s ON fp.siswa_id = s.id
                INNER JOIN kelas k ON s.kelas_id = k.id
                WHERE fp.is_active = 1 AND s.is_active = 1
                """
            )
            rows = cursor.fetchall()
        finally:
            conn.close()

        profiles: List[Dict[str, Any]] = []
        vectors: List[np.ndarray] = []

        for row in rows:
            try:
                emb = np.array(json.loads(row["embedding"]), dtype=np.float32)
                emb = self._normalize(emb)
                if emb.ndim != 1 or emb.size == 0:
                    continue
                profiles.append(
                    {
                        "profile_id": row["profile_id"],
                        "siswa_id": row["siswa_id"],
                        "nisn": row["nisn"],
                        "nama_lengkap": row["nama_lengkap"],
                        "nama_kelas": row["nama_kelas"],
                    }
                )
                vectors.append(emb)
            except Exception:
                continue

        with self._lock:
            self._profiles = profiles
            self._matrix = np.vstack(vectors) if vectors else None

        return len(profiles)

    def extract_embedding(self, image_bytes: bytes) -> List[float]:
        """Mengekstrak embedding 512-dim dari 1 wajah utama pada gambar."""
        img = self._decode_image(image_bytes)
        faces = self.app.get(img)

        if not faces:
            raise ValueError("Wajah tidak terdeteksi. Pastikan pencahayaan cukup dan wajah menghadap kamera.")
        if len(faces) > 1:
            raise ValueError("Terdeteksi lebih dari 1 wajah. Pastikan hanya ada 1 siswa di depan kamera.")

        emb = self._normalize(faces[0].embedding.astype(np.float32))
        return emb.tolist()

    def recognize_face(self, image_bytes: bytes, threshold: float = 0.45) -> Dict[str, Any]:
        """Mencocokkan wajah terbesar di frame dengan seluruh profil aktif."""
        img = self._decode_image(image_bytes)
        faces = self.app.get(img)

        if not faces:
            return {
                "face_detected": False,
                "matched": False,
                "message": "Tidak ada wajah terdeteksi.",
            }

        # Ambil wajah dengan bounding box terbesar (paling dekat kamera)
        primary_face = max(
            faces,
            key=lambda f: (f.bbox[2] - f.bbox[0]) * (f.bbox[3] - f.bbox[1]),
        )
        query_emb = self._normalize(primary_face.embedding.astype(np.float32))

        with self._lock:
            if self._matrix is None or len(self._profiles) == 0:
                return {
                    "face_detected": True,
                    "matched": False,
                    "message": "Belum ada data wajah siswa yang terdaftar di sistem.",
                }

            scores = np.dot(self._matrix, query_emb)
            best_idx = int(np.argmax(scores))
            best_score = float(scores[best_idx])
            best_profile = self._profiles[best_idx]

        if best_score < threshold:
            return {
                "face_detected": True,
                "matched": False,
                "confidence_score": round(best_score, 4),
                "message": "Wajah belum dikenali.",
            }

        return {
            "face_detected": True,
            "matched": True,
            "siswa_id": best_profile["siswa_id"],
            "nisn": best_profile["nisn"],
            "nama_lengkap": best_profile["nama_lengkap"],
            "nama_kelas": best_profile["nama_kelas"],
            "confidence_score": round(best_score, 4),
            "message": "Wajah dikenali.",
        }
