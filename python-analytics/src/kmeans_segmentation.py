
import os
import json
from pathlib import Path

import numpy as np
import pandas as pd

from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler


# ==========================================================
# CONFIGURATION
# ==========================================================

PROJECT_ROOT = Path(__file__).resolve().parents[2]

ANALYTICS_DIR = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
)

WORK_DIR = Path(
    os.environ.get(
        "ANALYTICS_WORK_DIR",
        str(ANALYTICS_DIR / "output")
    )
)

OUTPUT_DIR = Path(
    os.environ.get(
        "ANALYTICS_OUTPUT_DIR",
        str(ANALYTICS_DIR / "output")
    )
)

INPUT_FILE = WORK_DIR / "segmentation_cleaned.json"

RESULT_FILE = OUTPUT_DIR / "segmentation_results.json"
CENTROIDS_FILE = OUTPUT_DIR / "segmentation_centroids.json"

FEATURES = [
    "revenu_mensuel",
    "depenses_moyennes",
    "taux_epargne",
    "nombre_transactions",
    "depense_moyenne",
]

N_CLUSTERS = 2


# ==========================================================
# 1. CHARGEMENT DU DATASET
# ==========================================================

def load_dataset():

    if not INPUT_FILE.exists():
        raise FileNotFoundError(
            f"Dataset introuvable : {INPUT_FILE}"
        )

    with open(INPUT_FILE, "r", encoding="utf-8") as file:
        data = json.load(file)

    if not isinstance(data, list):
        raise ValueError(
            "Le dataset doit contenir une liste JSON."
        )

    df = pd.DataFrame(data)

    print("\nDATASET CHARGE AVEC SUCCES")
    print("Nombre d'utilisateurs :", len(df))
    print("Colonnes :", list(df.columns))

    return df


# ==========================================================
# 2. PREPARATION DES DONNEES
# ==========================================================

def prepare_data(df):

    required_columns = ["user_id"] + FEATURES

    missing_columns = [
        col for col in required_columns
        if col not in df.columns
    ]

    if missing_columns:
        raise ValueError(
            f"Colonnes manquantes : {missing_columns}"
        )

    if df["user_id"].isna().any():
        raise ValueError(
            "Certains utilisateurs n'ont pas d'identifiant."
        )

    if df["user_id"].duplicated().any():
        raise ValueError(
            "Plusieurs lignes existent pour un même utilisateur. "
            "Vérifie les agrégations dans AnalyticsDataService."
        )

    for col in FEATURES:
        df[col] = pd.to_numeric(
            df[col],
            errors="coerce"
        )

    df[FEATURES] = df[FEATURES].replace(
        [np.inf, -np.inf],
        np.nan
    )

    for col in FEATURES:

        if df[col].isna().all():
            raise ValueError(
                f"La variable {col} ne contient aucune valeur exploitable."
            )

        if df[col].isna().any():
            median_value = df[col].median()

            df[col] = df[col].fillna(median_value)

    if not np.isfinite(df[FEATURES].to_numpy()).all():
        raise ValueError(
            "Des valeurs non numériques persistent dans le dataset."
        )

    user_ids = df["user_id"].tolist()

    X = df[FEATURES].copy()

    print("\nPREPARATION TERMINEE")
    print("Variables utilisées :", FEATURES)
    print("Identifiants conservés :", user_ids)
    print("Valeurs manquantes :", X.isna().sum().sum())

    return df, X, user_ids


# ==========================================================
# 3. NORMALISATION
# ==========================================================

def normalize_data(X):

    scaler = StandardScaler()

    X_scaled = scaler.fit_transform(X)

    print("\nNORMALISATION TERMINEE")
    print("Moyennes :", scaler.mean_.round(3))
    print("Echelles :", scaler.scale_.round(3))

    return X_scaled, scaler


# ==========================================================
# 4. APPLICATION DE K-MEANS
# ==========================================================

def apply_kmeans(X_scaled):

    n_samples = len(X_scaled)

    if not 2 <= N_CLUSTERS < n_samples:
        raise ValueError(
            "Le nombre de clusters doit être au moins 2 "
            "et inférieur au nombre d'utilisateurs."
        )

    model = KMeans(
        n_clusters=N_CLUSTERS,
        init="k-means++",
        n_init=10,
        max_iter=300,
        random_state=42
    )

    clusters = model.fit_predict(X_scaled)

    print("\nAPPRENTISSAGE K-MEANS TERMINE")
    print("Nombre de clusters :", N_CLUSTERS)
    print("Nombre d'iterations :", model.n_iter_)
    print("Inertie :", round(model.inertia_, 4))

    return model, clusters


# ==========================================================
# 5. CONSTRUCTION DES RESULTATS
# ==========================================================

def build_results(df, model, clusters, scaler):

    results = df[["user_id"] + FEATURES].copy()

    results["cluster_id"] = clusters.astype(int)

    results["segment"] = results["cluster_id"].map(
        lambda cluster: f"Segment {cluster + 1}"
    )

    centers_original = scaler.inverse_transform(
        model.cluster_centers_
    )

    centroids = []

    for cluster_id, center in enumerate(centers_original):

        centroids.append({
            "cluster_id": int(cluster_id),
            "segment": f"Segment {cluster_id + 1}",
            "nombre_utilisateurs": int(
                (clusters == cluster_id).sum()
            ),
            "centroid": {
                feature: round(float(value), 3)
                for feature, value in zip(FEATURES, center)
            }
        })

    return results, centroids


# ==========================================================
# 6. EXPORT DES RESULTATS
# ==========================================================

def export_results(results, centroids):

    OUTPUT_DIR.mkdir(
        parents=True,
        exist_ok=True
    )

    if isinstance(results, pd.DataFrame):
        results.to_json(
            RESULT_FILE,
            orient="records",
            force_ascii=False,
            indent=4
        )
    else:
        with open(
            RESULT_FILE,
            "w",
            encoding="utf-8"
        ) as file:
            json.dump(
                results,
                file,
                ensure_ascii=False,
                indent=4
            )

    with open(
        CENTROIDS_FILE,
        "w",
        encoding="utf-8"
    ) as file:
        json.dump(
            centroids,
            file,
            ensure_ascii=False,
            indent=4
        )

    print("\nEXPORT TERMINE")
    print("Résultats :", RESULT_FILE)
    print("Centroïdes :", CENTROIDS_FILE)


# ==========================================================
# 7. AFFICHAGE DU BILAN
# ==========================================================

def display_results(results, centroids):

    print("\n========== RESULTATS K-MEANS ==========")

    print("\nRépartition des utilisateurs :")

    print(
        results.groupby("segment")["user_id"]
        .count()
        .rename("nombre_utilisateurs")
    )

    print("\nAffectation des utilisateurs :")

    print(
        results[
            ["user_id", "cluster_id", "segment"]
        ].to_string(index=False)
    )

    print("\nPROFILS MOYENS DES CLUSTERS :")

    for centroid in centroids:

        print(
            f"\n{centroid['segment']} "
            f"({centroid['nombre_utilisateurs']} utilisateurs)"
        )

        for feature, value in centroid["centroid"].items():
            print(f"{feature} : {value}")

    print("\nSegmentation terminée avec succès.")


# ==========================================================
# PROGRAMME PRINCIPAL
# ==========================================================

def main():

    print("=" * 60)
    print("       FINANCIAL USER SEGMENTATION - K-MEANS")
    print("=" * 60)

    df = load_dataset()

    # Aucun utilisateur ou historique insuffisant
    if len(df) < 3:

        print(
            "\nSegmentation indisponible : "
            "moins de trois utilisateurs analysables."
        )

        export_results([], [])

        print("Segmentation terminée sans apprentissage.")
        return

    df, X, user_ids = prepare_data(df)

    X_scaled, scaler = normalize_data(X)

    model, clusters = apply_kmeans(X_scaled)

    results, centroids = build_results(
        df,
        model,
        clusters,
        scaler
    )

    export_results(results, centroids)

    display_results(results, centroids)


if __name__ == "__main__":
    main()
