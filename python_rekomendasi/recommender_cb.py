from fastapi import APIRouter
from pydantic import BaseModel
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import linear_kernel

router = APIRouter()

# Struktur input dari Laravel
class Item(BaseModel):
    id: int
    nama: str
    kategori: str
    jenis: str
    deskripsi: str = ""
    harga_sewa: float = 0
    gambar: str | None = None

class CBRequest(BaseModel):
    items: list[Item]

@router.post("/content-based")
def content_based(req: CBRequest):

    # Convert ke DataFrame
    df = pd.DataFrame([item.dict() for item in req.items])

    # Gabungkan fitur menjadi 1 kolom
    df["content"] = (
        df["nama"].fillna("") + " " +
        df["kategori"].fillna("") + " " +
        df["jenis"].fillna("") + " " +
        df["deskripsi"].fillna("")
    )

    # TF-IDF
    vectorizer = TfidfVectorizer(stop_words="english")
    tfidf_matrix = vectorizer.fit_transform(df["content"])

    # Cosine similarity matrix
    cosine_sim = linear_kernel(tfidf_matrix, tfidf_matrix)

    # Buat rekomendasi untuk setiap item
    recommendations = {}

    for idx, row in df.iterrows():
        similarity_scores = list(enumerate(cosine_sim[idx]))
        similarity_scores = sorted(similarity_scores, key=lambda x: x[1], reverse=True)
        similarity_scores = similarity_scores[1:6]  # ambil 5 item mirip

        recommended_ids = df.iloc[[i[0] for i in similarity_scores]]["id"].tolist()

        recommendations[row["id"]] = recommended_ids

    return {"content_based": recommendations}
