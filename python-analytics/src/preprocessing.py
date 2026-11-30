
import os
import json
from pathlib import Path

import numpy as np
import pandas as pd


# ============================================================
# 1. CONFIGURATION DES CHEMINS
# ============================================================

# Racine du projet Laravel
PROJECT_ROOT = Path(__file__).resolve().parents[2]

# Dossier principal Analytics
ANALYTICS_DIR = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
)

# Dossier contenant les fichiers JSON exportés par Laravel
INPUT_DIR = Path(
    os.environ.get(
        "ANALYTICS_INPUT_DIR",
        str(ANALYTICS_DIR / "input")
    )
)

# Dossier de travail pour les données nettoyées
OUTPUT_DIR = Path(
    os.environ.get(
        "ANALYTICS_WORK_DIR",
        str(ANALYTICS_DIR / "output")
    )
)

OUTPUT_DIR.mkdir(parents=True, exist_ok=True)


# ============================================================
# 2. LECTURE DES FICHIERS JSON
# ============================================================

def load_dataset(filename):

    file_path = INPUT_DIR / filename

    if not file_path.exists():
        raise FileNotFoundError(
            f"Fichier introuvable : {file_path}"
        )

    with open(file_path, "r", encoding="utf-8") as file:
        data = json.load(file)

    if not isinstance(data, list):
        raise ValueError(
            f"Le fichier {filename} doit contenir une liste JSON."
        )

    df = pd.DataFrame(data)

    print(f"\nFichier chargé : {filename}")
    print(f"Nombre de lignes : {len(df)}")

    return df


# ============================================================
# 3. FONCTIONS GENERALES DE NETTOYAGE
# ============================================================

def clean_numeric_columns(df, columns):

    df = df.copy()

    for column in columns:

        if column in df.columns:

            df[column] = pd.to_numeric(
                df[column],
                errors="coerce"
            )

    # Remplacer les valeurs infinies par NaN
    df = df.replace(
        [np.inf, -np.inf],
        np.nan
    )

    return df


def remove_duplicates(df):

    initial_count = len(df)

    df = df.drop_duplicates().copy()

    removed = initial_count - len(df)

    print(f"Doublons supprimés : {removed}")

    return df


def save_dataset(df, filename):

    output_path = OUTPUT_DIR / filename

    df.to_json(
        output_path,
        orient="records",
        indent=4,
        force_ascii=False
    )

    print(f"Fichier sauvegardé : {output_path}")


# ============================================================
# 4. DATASET 1 : DETECTION DES ANOMALIES
# ============================================================

def preprocess_anomalies():

    print("\n========== ANOMALIES ==========")

    df = load_dataset("anomalies.json")

    if df.empty:
        print("Aucune dépense disponible.")
        return df

    required_columns = [
        "transaction_id",
        "user_id",
        "montant",
        "categorie",
        "date",
        "jour",
        "mois"
    ]

    missing = [
        col for col in required_columns
        if col not in df.columns
    ]

    if missing:
        raise ValueError(
            f"Colonnes manquantes : {missing}"
        )

    # Conversion numérique
    df = clean_numeric_columns(
        df,
        ["transaction_id", "user_id", "montant", "jour", "mois"]
    )

    # Supprimer les lignes incomplètes
    df = df.dropna(
        subset=[
            "transaction_id",
            "user_id",
            "montant",
            "jour",
            "mois"
        ]
    )

    # Supprimer les valeurs invalides
    df = df[
        (df["montant"] > 0)
        & (df["jour"].between(1, 31))
        & (df["mois"].between(1, 12))
        & (df["user_id"] > 0)
        & (df["transaction_id"] > 0)
    ].copy()

    # Vérifier l'unicité des transactions
    if df["transaction_id"].duplicated().any():
        raise ValueError(
            "Plusieurs lignes possèdent le même identifiant de transaction."
        )

    # Nettoyer les catégories
    df["categorie"] = (
        df["categorie"]
        .fillna("Sans catégorie")
        .astype(str)
        .str.strip()
    )

    df.loc[
        df["categorie"] == "",
        "categorie"
    ] = "Sans catégorie"

    # Conserver les transactions distinctes
    # L'unicité est vérifiée par transaction_id
    df = df.reset_index(drop=True)

    print(f"Dépenses conservées : {len(df)}")

    return df


# ============================================================
# 5. DATASET 2 : SEGMENTATION DES UTILISATEURS
# ============================================================

def preprocess_segmentation():

    print("\n========== SEGMENTATION ==========")

    df = load_dataset("segmentation.json")

    if df.empty:
        print("Aucun utilisateur disponible.")
        return df

    required_columns = [
        "user_id",
        "revenu_mensuel",
        "depenses_moyennes",
        "nombre_transactions"
    ]

    missing = [
        col for col in required_columns
        if col not in df.columns
    ]

    if missing:
        raise ValueError(
            f"Colonnes manquantes : {missing}"
        )

    numeric_columns = [
        "user_id",
        "revenu_mensuel",
        "depenses_moyennes",
        "taux_epargne",
        "nombre_transactions",
        "depense_moyenne"
    ]

    df = clean_numeric_columns(
        df,
        numeric_columns
    )

    # Supprimer les utilisateurs incomplets
    df = df.dropna(
        subset=required_columns
    )

    # Vérifier la cohérence des données
    df = df[
        (df["user_id"] > 0)
        & (df["revenu_mensuel"] >= 0)
        & (df["depenses_moyennes"] >= 0)
        & (df["nombre_transactions"] >= 0)
    ].copy()

    # Compléter les autres variables manquantes
    optional_columns = [
        "taux_epargne",
        "depense_moyenne"
    ]

    for column in optional_columns:

        if column in df.columns:

            median = df[column].median()

            if pd.notna(median):
                df[column] = df[column].fillna(median)

    # Suppression des doublons
    df = remove_duplicates(df)

    df = df.reset_index(drop=True)

    print(f"Utilisateurs conservés : {len(df)}")

    return df


# ============================================================
# 6. DATASET 3 : PREVISION DES DEPENSES
# ============================================================

def preprocess_forecasting():

    print("\n========== FORECASTING ==========")

    df = load_dataset("forecasting.json")

    if df.empty:
        print("Aucun historique de dépenses disponible.")
        return df

    required_columns = [
        "user_id",
        "mois",
        "total_depenses",
        "nombre_depenses"
    ]

    missing = [
        col for col in required_columns
        if col not in df.columns
    ]

    if missing:
        raise ValueError(
            f"Colonnes manquantes : {missing}"
        )

    df = clean_numeric_columns(
        df,
        [
            "user_id",
            "total_depenses",
            "nombre_depenses",
            "depense_moyenne"
        ]
    )

    # Supprimer les lignes incomplètes
    df = df.dropna(
        subset=required_columns
    )

    # Vérifier les valeurs financières
    df = df[
        (df["user_id"] > 0)
        & (df["total_depenses"] >= 0)
        & (df["nombre_depenses"] > 0)
    ].copy()

    # Convertir le mois en date
    df["mois"] = pd.to_datetime(
        df["mois"] + "-01",
        format="%Y-%m-%d",
        errors="coerce"
    )

    df = df.dropna(subset=["mois"])

    # Calculer la dépense moyenne si nécessaire
    if "depense_moyenne" not in df.columns:
        df["depense_moyenne"] = (
            df["total_depenses"]
            / df["nombre_depenses"]
        )

    else:
        df["depense_moyenne"] = (
            df["depense_moyenne"].fillna(
                df["total_depenses"]
                / df["nombre_depenses"]
            )
        )

    # Suppression des doublons
    df = remove_duplicates(df)

    # Tri chronologique par utilisateur
    df = df.sort_values(
        ["user_id", "mois"]
    )

    # Convertir la date au format JSON
    df["mois"] = df["mois"].dt.strftime("%Y-%m")

    df = df.reset_index(drop=True)

    print(f"Périodes conservées : {len(df)}")

    return df


# ============================================================
# 7. EXECUTION PRINCIPALE
# ============================================================

def main():

    print("=" * 60)
    print("       FINANCIAL DATA PREPROCESSING")
    print("=" * 60)

    # Prétraitement des trois datasets
    anomalies = preprocess_anomalies()

    segmentation = preprocess_segmentation()

    forecasting = preprocess_forecasting()

    # Export des données nettoyées
    print("\n========== EXPORT DES RESULTATS ==========")

    save_dataset(
        anomalies,
        "anomalies_cleaned.json"
    )

    save_dataset(
        segmentation,
        "segmentation_cleaned.json"
    )

    save_dataset(
        forecasting,
        "forecasting_cleaned.json"
    )

    # Résumé final
    print("\n========== RESUME FINAL ==========")

    print("Anomalies :", len(anomalies), "lignes")

    print("Segmentation :", len(segmentation), "utilisateurs")

    print("Forecasting :", len(forecasting), "périodes")

    print("\nPrétraitement terminé avec succès.")


# ============================================================
# 8. POINT D'ENTREE DU PROGRAMME
# ============================================================

if __name__ == "__main__":
    main()
