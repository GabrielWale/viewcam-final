# app.py
from fastapi import FastAPI
from pydantic import BaseModel
from typing import List, Optional
import numpy as np
from sentence_transformers import SentenceTransformer, util

app = FastAPI(title="ViewCam Recommender")

# ----- Configurable weights -----
SIM_WEIGHT = 0.8
PRICE_WEIGHT = 0.2
CATEGORY_BONUS = 0.12  # bonus when category matches inferred intent
TOP_K = 8

# ----- Load embedding model (do this once) -----
embed_model = SentenceTransformer("sentence-transformers/all-MiniLM-L6-v2")


class Item(BaseModel):
    id: int
    nama: str
    deskripsi: Optional[str] = ""
    harga_sewa: float
    kategori: Optional[str] = ""
    jenis: Optional[str] = ""
    gambar: Optional[str] = None


class Query(BaseModel):
    query: str
    items: List[Item]


def infer_category_intent(query: str):
    q = query.lower()

    # ======================
    # KAMERA
    # ======================
    kamera_keywords = [
        # Basic
        "kamera", "camera", "mirrorless", "dslr", "compact",
        "body only", "kit lens", "video camera", "camcorder",

        # Brand
        "canon", "sony", "nikon", "fujifilm", "fuji", 
        "lumix", "panasonic", "blackmagic", "bmpcc", "leica",

        # Sensor
        "full frame", "fullframe", "aps-c", "apsc", "micro four thirds",
        "mft", "1 inch sensor", "medium format",

        # Kebutuhan/Genre
        "vlogging", "vlog", "cinematic", "filmmaking", "youtube",
        "wedding", "produk", "portrait", "landscape",

        # Level Pengguna
        "beginner", "pemula", "entry level", "intermediate",
        "professional", "pro", "haig level", "high end",

        # Kebutuhan Teknis
        "low light", "malam", "gelap", "stabil", "touring", "ringan",
        "slow motion", "120fps", "4k", "6k", "8k"
    ]

    if any(k in q for k in kamera_keywords):
        return "kamera"

    # ======================
    # LENSA
    # ======================
    lensa_keywords = [
        "lensa", "lens", "prime", "zoom", "wide", "tele", 
        "telephoto", "macro", "portrait", "bokeh",
        "50mm", "85mm", "35mm", "24mm", "200mm", "70-200",
        "sigma", "tamron", "viltrox", "tokina", "laowa",
        "f1.2", "f1.4", "f1.8", "f2.0", "f2.8", "f4"
    ]

    if any(k in q for k in lensa_keywords):
        return "lensa"

    # ======================
    # GIMBAL
    # ======================
    gimbal_keywords = [
        "gimbal", "stabilizer", "stabilizer kamera",
        "ronin", "rs2", "rs3", "rs4", "rsc2",
        "zhiyun", "weebill", "crane", "smooth", "feiyu"
    ]

    if any(k in q for k in gimbal_keywords):
        return "gimbal"

    # ======================
    # TRIPOD / MONOPOD
    # ======================
    tripod_keywords = ["tripod", "monopod", "stand", "light stand"]

    if any(k in q for k in tripod_keywords):
        return "tripod"

    # ======================
    # DRONE
    # ======================    
    drone_keywords = [
        # Umum
        "drone", "quad", "multirotor", "fpv", "cinewhoop",

        # DJI Mavic Series
        "mavic", "mavic pro", "air 2", "air 2s", "air 3", "air 3s",
        "mini", "mini se", "mini 2", "mini 3", "mini 3 pro",
        "mini 4", "mini 4 pro",

        # DJI Premium Series
        "phantom", "inspire", "avata",

        # Brand lain
        "autel", "skydio"
    ]

    if any(k in q for k in drone_keywords):
        return "drone"

    # ======================
    # AUDIO
    # ======================
    audio_keywords = [
        "mic", "microphone", "shotgun", "wireless mic", "mic wireless",
        "lav mic", "clip on", "rode", "boya", "wireless go", "wireless me"
    ]

    if any(k in q for k in audio_keywords):
        return "audio"

    # ======================
    # LIGHTING
    # ======================
    lighting_keywords = [
        "lighting", "light", "lampu", "softbox", "led",
        "cob", "cob light", "continuous light", "godox", "aputure"
    ]

    if any(k in q for k in lighting_keywords):
        return "lighting"

    # ======================
    # MEMORY CARD
    # ======================
    memory_keywords = [
        "sd card", "memory card", "micro sd", "cfexpress", "sdxc", "sdhc"
    ]

    if any(k in q for k in memory_keywords):
        return "memory"

    # ======================
    # ACTION CAM
    # ======================
    action_cam_keywords = [
        "gopro", "osmo action", "dji action", "action cam", "adventure", "outdoor cam"
    ]

    if any(k in q for k in action_cam_keywords):
        return "action-camera"

    # ======================
    # FALLBACK
    # ======================
    return None



@app.post("/rekomendasi")
def rekomendasi(body: Query):
    query = (body.query or "").strip()
    items = body.items or []

    # If no items, return empty
    if not items:
        return {"query": query, "results": []}

    # 1) Pre-filter by hard rules (HARD filter if query clearly for category)
    inferred = infer_category_intent(query)
    if inferred:
        # Keep only items whose kategori contains inferred (case-insensitive)
        filtered = [it for it in items if it.kategori and inferred in it.kategori.lower()]
        if len(filtered) >= 1:
            items = filtered

    # 2) Augment descriptions (name + category + description)
    descriptions = [
        f"{it.nama}. Kategori: {it.kategori or ''}. Deskripsi: {it.deskripsi or ''}"
        for it in items
    ]

    # 3) Embedding
    item_embs = embed_model.encode(descriptions, normalize_embeddings=True)
    q_emb = embed_model.encode([query], normalize_embeddings=True)

    # cosine similarity (1 x N)
    sims = util.cos_sim(q_emb, item_embs)[0].cpu().tolist()

    # 4) Price scoring: normalize so that cheaper -> higher score in [0,1]
    prices = np.array([float(it.harga_sewa or 0.0) for it in items], dtype=float)
    max_p = prices.max()
    min_p = prices.min()
    # avoid divide by zero
    price_scores = 1 - ((prices - min_p) / (max_p - min_p + 1e-8))

    # 5) Category bonus (soft)
    q_lower = query.lower()
    final_scores = []
    for idx, it in enumerate(items):
        sim = float(sims[idx])
        p_score = float(price_scores[idx])

        bonus = 0.0
        # stronger bonus if query intent and item matches that category
        if inferred and it.kategori and inferred == it.kategori.lower():
            bonus += CATEGORY_BONUS

        # extra small boost if query contains the item's name
        if it.nama and it.nama.lower() in q_lower:
            bonus += 0.04

        # Final weighted score
        score = SIM_WEIGHT * sim + PRICE_WEIGHT * p_score + bonus
        final_scores.append(score)

    # 6) Assemble and rank
    ranked = sorted(
        zip(items, sims, price_scores, final_scores),
        key=lambda x: x[3],
        reverse=True
    )

    results = []
    for it, sim, p_score, f_score in ranked[:TOP_K]:
        results.append({
            "id": it.id,
            "nama": it.nama,
            "deskripsi": it.deskripsi,
            "harga_sewa": it.harga_sewa,
            "kategori": it.kategori,
            "jenis": it.jenis,
            "gambar": it.gambar,
            "similarity": float(sim),
            "price_score": float(p_score),
            "final_score": float(f_score)
        })

    return {"query": query, "results": results}
