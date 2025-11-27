import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
import joblib

# Baca dataset
df = pd.read_csv("intent_dataset.csv")
df = df.dropna(subset=['query', 'intent'])

# Vectorize teks → angka
vectorizer = TfidfVectorizer(ngram_range=(1, 2), max_features=5000)
X = vectorizer.fit_transform(df['query'].astype(str))
y = df['intent'].astype(str)

# Train model
clf = LogisticRegression(max_iter=1000)
clf.fit(X, y)

# Simpan model dan vectorizer
joblib.dump(vectorizer, "intent_vectorizer.joblib")
joblib.dump(clf, "intent_clf.joblib")

print(" Model intent berhasil dilatih dan disimpan!")
