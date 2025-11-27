import pandas as pd
import numpy as np
from sentence_transformers import SentenceTransformer

# Gunakan model multilingual (bisa Bahasa Indonesia)
MODEL_NAME = "paraphrase-multilingual-MiniLM-L12-v2"
model = SentenceTransformer(MODEL_NAME)

# Baca file katalog kamera
df = pd.read_csv("items.csv", dtype=str).fillna("")

# Gabungkan teks penting dari tiap item
texts = (df['title'] + ". " + df['description'] + ". " + df.get('tags', '')).tolist()

print(" Membuat embeddings untuk", len(texts), "produk...")

# Encode (ubah teks jadi vektor numerik)
embeddings = model.encode(texts, show_progress_bar=True, normalize_embeddings=True)

# Simpan hasil embeddings & metadata
np.save("item_embeddings.npy", embeddings)
df.to_csv("items_with_index.csv", index=False)

print(" Embeddings berhasil dibuat dan disimpan!")
