
import json
from pathlib import Path

import pandas as pd
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import silhouette_score

# ==================================================
# 1. CONFIGURATION DES CHEMINS
# ==================================================

PROJECT_ROOT = Path(__file__).resolve().parents[2]

OUTPUT_DIR = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
    / "output"
)

DATA_FILE = OUTPUT_DIR / "segmentation_cleaned.json"
RESULT_FILE = OUTPUT_DIR / "segmentation_results.json"

# ==================================================
# 2. CHARGEMENT DES DONNEES
# ==================================================

print("=" * 55)
print("       EVALUATION DU MODELE K-MEANS")
print("=" * 55)

with open(DATA_FILE, "r", encoding="utf-8") as f:
    data = json.load(f)

with open(RESULT_FILE, "r", encoding="utf-8") as f:
    results = json.load(f)

df_data = pd.DataFrame(data)
df_results = pd.DataFrame(results)

print("\nDonnees chargees avec succes.")
print("Nombre d'utilisateurs :", len(df_data))

# ==================================================
# 3. RECUPERATION DES VARIABLES
# ==================================================

features = [
    "revenu_mensuel",
    "depenses_moyennes",
    "taux_epargne",
    "nombre_transactions",
    "depense_moyenne"
]

df = df_data.merge(
    df_results[["user_id", "cluster_id"]],
    on="user_id",
    how="inner",
    validate="one_to_one"
)

X = df[features].astype(float)
labels = df["cluster_id"].values

# ==================================================
# 4. NORMALISATION
# ==================================================

scaler = StandardScaler()
X_scaled = scaler.fit_transform(X)

print("\nNormalisation terminee.")

# ==================================================
# 5. VERIFICATION DES CLUSTERS
# ==================================================

nombre_clusters = len(set(labels))
nombre_users = len(labels)

print("\nNombre de clusters :", nombre_clusters)
print("Nombre d'utilisateurs :", nombre_users)

print("\nRepartition des utilisateurs :")

for cluster, count in df["cluster_id"].value_counts().sort_index().items():
    print(f"Cluster {cluster} : {count} utilisateur(s)")

# ==================================================
# 6. CALCUL DU SILHOUETTE SCORE
# ==================================================

if 2 <= nombre_clusters < nombre_users:

    score = silhouette_score(X_scaled, labels)

    print("\n" + "=" * 55)
    print("             RESULTAT DE L'EVALUATION")
    print("=" * 55)

    print(f"\nSilhouette Score : {score:.4f}")

    if score >= 0.50:
        print("Interpretation : Bonne separation des clusters.")

    elif score >= 0.25:
        print("Interpretation : Separation moderee des clusters.")

    else:
        print("Interpretation : Separation faible des clusters.")

    print("\nEvaluation terminee avec succes.")

else:
    print("\nEvaluation impossible.")
    print("Il faut au moins 2 clusters et moins de clusters que d'utilisateurs.")

print("\nAttention : le dataset actuel contient peu d'utilisateurs.")
print("Le resultat est donc preliminaire.")
