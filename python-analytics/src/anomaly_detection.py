
import json
from pathlib import Path

import pandas as pd
from sklearn.ensemble import IsolationForest


# =====================================================
# 1. CONFIGURATION DES CHEMINS
# =====================================================

PROJECT_ROOT = Path(__file__).resolve().parents[2]

INPUT_FILE = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
    / "output"
    / "anomalies_cleaned.json"
)

OUTPUT_DIR = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
    / "output"
)

OUTPUT_FILE = OUTPUT_DIR / "anomalies_results.json"


# =====================================================
# 2. CHARGEMENT DES DONNEES
# =====================================================

def load_data():

    if not INPUT_FILE.exists():
        raise FileNotFoundError(
            f"Fichier introuvable : {INPUT_FILE}"
        )

    with open(INPUT_FILE, "r", encoding="utf-8") as file:
        data = json.load(file)

    if not isinstance(data, list):
        raise ValueError(
            "Le fichier des dépenses doit contenir une liste JSON."
        )

    df = pd.DataFrame(data)

    required_columns = [
        "transaction_id",
        "user_id",
        "montant",
        "categorie",
        "date",
        "jour",
        "mois"
    ]

    # Aucun enregistrement à analyser
    if df.empty:
        print("Aucune dépense disponible pour l'analyse.")

        return pd.DataFrame(
            columns=required_columns
        )

    missing = [
        col for col in required_columns
        if col not in df.columns
    ]

    if missing:
        raise ValueError(
            f"Colonnes manquantes : {missing}"
        )

    # Vérifier les identifiants de transactions
    transaction_ids = pd.to_numeric(
        df["transaction_id"],
        errors="coerce"
    )

    if (
        transaction_ids.isna().any()
        or (transaction_ids <= 0).any()
        or (transaction_ids % 1 != 0).any()
    ):
        raise ValueError(
            "Certains identifiants de transactions sont invalides."
        )

    if transaction_ids.duplicated().any():
        raise ValueError(
            "Des identifiants de transactions sont dupliqués."
        )

    print("Dataset chargé avec succès.")
    print("Nombre de dépenses :", len(df))

    return df


# =====================================================
# 3. PREPARATION DES VARIABLES
# =====================================================

def prepare_features(df):

    # Conserver les variables utilisées par le modèle
    features = df[
        ["montant", "jour", "mois", "categorie"]
    ].copy()

    features["montant"] = pd.to_numeric(
        features["montant"],
        errors="coerce"
    )

    features["jour"] = pd.to_numeric(
        features["jour"],
        errors="coerce"
    )

    features["mois"] = pd.to_numeric(
        features["mois"],
        errors="coerce"
    )

    features["categorie"] = (
        features["categorie"]
        .fillna("Inconnue")
        .astype(str)
    )

    # Vérifier les valeurs numériques
    if features[
        ["montant", "jour", "mois"]
    ].isnull().any().any():

        raise ValueError(
            "Certaines variables numériques sont invalides."
        )

    # Transformer les catégories en variables numériques
    features = pd.get_dummies(
        features,
        columns=["categorie"],
        dtype=int
    )

    return features


# =====================================================
# 4. ENTRAINEMENT ISOLATION FOREST
# =====================================================

def detect_anomalies(df, features):

    model = IsolationForest(
        n_estimators=200,
        contamination=0.10,
        random_state=42
    )

    predictions = model.fit_predict(features)

    # 1 = normal ; -1 = anomalie
    df["is_anomaly"] = predictions == -1

    # Plus le score est élevé, plus l'observation
    # est considérée comme anormale.
    df["anomaly_score"] = (
        -model.decision_function(features)
    ).round(6)

    df["statut"] = df["is_anomaly"].map({
        True: "anomalie",
        False: "normal"
    })

    return df


# =====================================================
# 5. EXPORT DES RESULTATS
# =====================================================

def export_results(df):

    OUTPUT_DIR.mkdir(
        parents=True,
        exist_ok=True
    )

    records = df.to_dict(orient="records")

    with open(
        OUTPUT_FILE,
        "w",
        encoding="utf-8"
    ) as file:

        json.dump(
            records,
            file,
            ensure_ascii=False,
            indent=4
        )

    print("\nRésultats sauvegardés :")
    print(OUTPUT_FILE)


# =====================================================
# 6. EXECUTION PRINCIPALE
# =====================================================

def main():

    print("=" * 55)
    print("       FINANCIAL ANOMALY DETECTION")
    print("=" * 55)

    df = load_data()

    # Gérer le cas où aucune dépense n'existe
    if df.empty:

        df["is_anomaly"] = pd.Series(dtype=bool)
        df["anomaly_score"] = pd.Series(dtype=float)
        df["statut"] = pd.Series(dtype=str)

        export_results(df)

        print("\nTotal des dépenses : 0")
        print("Dépenses normales : 0")
        print("Anomalies détectées : 0")
        print("\nDétection terminée avec succès.")

        return

    features = prepare_features(df)

    print("\nVariables utilisées :")
    print(list(features.columns))

    results = detect_anomalies(
        df,
        features
    )

    anomalies = results[
        results["is_anomaly"]
    ]

    print("\n========== RESULTATS ==========")

    print("Total des dépenses :", len(results))
    print(
        "Dépenses normales :",
        len(results) - len(anomalies)
    )
    print("Anomalies détectées :", len(anomalies))

    if not anomalies.empty:

        print("\nDépenses inhabituelles :")

        print(
            anomalies[
                [
                    "transaction_id",
                    "user_id",
                    "date",
                    "montant",
                    "categorie",
                    "anomaly_score",
                    "statut"
                ]
            ].to_string(index=False)
        )

    export_results(results)

    print("\nDétection terminée avec succès.")


if __name__ == "__main__":
    main()
