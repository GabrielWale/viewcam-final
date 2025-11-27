from fastapi import FastAPI
from pydantic import BaseModel
from typing import List
import pandas as pd
import numpy as np

app = FastAPI(title="UserBased Recommender")

class Rental(BaseModel):
    user_id: int
    equipment_id: int

class UBRequest(BaseModel):
    target_user: int
    rentals: List[Rental]


@app.post("/user-based")
def user_based(req: UBRequest):

    # Convert rentals → dataframe
    df = pd.DataFrame([r.dict() for r in req.rentals])

    # Pivot table user-item (1 jika pernah pinjam)
    user_item = df.pivot_table(
        index="user_id",
        columns="equipment_id",
        aggfunc=len,
        fill_value=0
    )

    target = req.target_user

    # Jika user belum ada history sama sekali
    if target not in user_item.index:
        return {"recommendations": []}

    # Cosine similarity
    from numpy.linalg import norm

    def cosine(a, b):
        if norm(a) == 0 or norm(b) == 0:
            return 0
        return np.dot(a, b) / (norm(a) * norm(b))

    similarities = {}

    target_vec = user_item.loc[target].values

    for user in user_item.index:
        if user == target:
            continue
        similarities[user] = cosine(target_vec, user_item.loc[user].values)

    # Ranking user mirip
    similar_users = sorted(similarities, key=similarities.get, reverse=True)

    # Hitung rekomendasi
    recommendations = {}

    for u in similar_users:
        score = similarities[u]
        user_items = user_item.loc[u]

        for item_id, val in user_items.items():
            if val > 0 and user_item.loc[target, item_id] == 0:
                recommendations[item_id] = recommendations.get(item_id, 0) + score

    # Urutkan
    result = sorted(recommendations, key=recommendations.get, reverse=True)

    return {"recommendations": result[:6]}
