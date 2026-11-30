
import json
from pathlib import Path

import numpy as np
import pandas as pd

from sklearn.linear_model import LinearRegression
from sklearn.metrics import mean_absolute_error, mean_squared_error


# =====================================================
# 1. CONFIGURATION
# =====================================================

PROJECT_ROOT = Path(__file__).resolve().parents[2]

OUTPUT_DIR = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
    / "output"
)

INPUT_FILE = OUTPUT_DIR / "forecasting_cleaned.json"

RESULT_FILE = OUTPUT_DIR / "forecasting_results.json"

METRICS_FILE = OUTPUT_DIR / "forecasting_metrics.json"


# =====================================================
# 2. CHARGEMENT DES DONNEES
# =====================================================

print("=" * 60)
print("       FINANCIAL EXPENSE FORECASTING")
print("=" * 60)

with open(INPUT_FILE, "r", encoding="utf-8") as file:
    data = json.load(file)

df = pd.DataFrame(data)

required_columns = [
    "user_id",
    "mois",
    "total_depenses"
]

for column in required_columns:
    if column not in df.columns:
        raise ValueError(
            f"Colonne manquante : {column}"
        )

print("\nDataset charge avec succes.")
print("Nombre de lignes :", len(df))
print("Nombre d'utilisateurs :", df["user_id"].nunique())


# =====================================================
# 3. PREPARATION DES DONNEES
# =====================================================

df["mois"] = pd.to_datetime(
    df["mois"].astype(str) + "-01",
    errors="coerce"
)

df["total_depenses"] = pd.to_numeric(
    df["total_depenses"],
    errors="coerce"
)

df = df.dropna(
    subset=["user_id", "mois", "total_depenses"]
)

# Regrouper les éventuels doublons mensuels
df = (
    df.groupby(["user_id", "mois"], as_index=False)
    ["total_depenses"]
    .sum()
)

print("\nPreparation des donnees terminee.")


# =====================================================
# 4. APPRENTISSAGE ET PREVISION PAR UTILISATEUR
# =====================================================

results = []
all_actual = []
all_predicted = []

for user_id, group in df.groupby("user_id"):

    group = group.sort_values("mois").copy()

    # Completer les mois sans dépense avec zéro
    monthly = (
        group.set_index("mois")["total_depenses"]
        .resample("MS")
        .sum()
        .asfreq("MS", fill_value=0)
    )

    n = len(monthly)

    print("\n" + "-" * 50)
    print("UTILISATEUR :", user_id)
    print("Nombre de mois :", n)

    # Il faut au moins 3 mois pour notre prototype
    if n < 3:
        print("Historique insuffisant. Prevision ignoree.")
        continue

    # Variable temporelle
    X = np.arange(n).reshape(-1, 1)

    y = monthly.to_numpy(dtype=float)

    # =================================================
    # 5. EVALUATION TEMPORELLE
    # =================================================

    user_mae = None
    user_rmse = None

    if n >= 4:

        # Garder le dernier mois pour le test
        X_train = X[:-1]
        X_test = X[-1:]

        y_train = y[:-1]
        y_test = y[-1:]

        evaluation_model = LinearRegression()

        evaluation_model.fit(
            X_train,
            y_train
        )

        prediction_test = evaluation_model.predict(
            X_test
        )

        prediction_test = np.maximum(
            prediction_test,
            0
        )

        user_mae = float(
            mean_absolute_error(
                y_test,
                prediction_test
            )
        )

        user_rmse = float(
            np.sqrt(
                mean_squared_error(
                    y_test,
                    prediction_test
                )
            )
        )

        all_actual.extend(y_test.tolist())
        all_predicted.extend(prediction_test.tolist())

        print("Evaluation terminee.")
        print("MAE :", round(user_mae, 2))
        print("RMSE :", round(user_rmse, 2))

    else:
        print("Evaluation non disponible : historique trop court.")

    # =================================================
    # 6. APPRENTISSAGE FINAL
    # =================================================

    model = LinearRegression()

    model.fit(X, y)

    # Prévoir le mois suivant
    next_month_index = np.array([[n]])

    prediction = model.predict(
        next_month_index
    )[0]

    prediction = max(0, float(prediction))

    forecast_month = (
        monthly.index[-1] + pd.DateOffset(months=1)
    ).strftime("%Y-%m")

    last_month = monthly.index[-1].strftime("%Y-%m")

    # =================================================
    # 7. ENREGISTREMENT DU RESULTAT
    # =================================================

    results.append({

        "user_id": int(user_id),

        "dernier_mois_observe": last_month,

        "mois_previsionnel": forecast_month,

        "depenses_previsionnelles": round(
            prediction, 2
        ),

        "depenses_historiques": [
            {
                "mois": date.strftime("%Y-%m"),
                "total_depenses": round(float(value), 2)
            }
            for date, value in monthly.items()
        ],

        "evaluation": {
            "mae": round(user_mae, 2)
            if user_mae is not None else None,

            "rmse": round(user_rmse, 2)
            if user_rmse is not None else None
        }

    })

    print("Dernier mois :", last_month)
    print("Mois previsionnel :", forecast_month)
    print("Depenses prevues :", round(prediction, 2))


# =====================================================
# 8. EVALUATION GLOBALE
# =====================================================

if all_actual:

    global_mae = float(
        mean_absolute_error(
            all_actual,
            all_predicted
        )
    )

    global_rmse = float(
        np.sqrt(
            mean_squared_error(
                all_actual,
                all_predicted
            )
        )
    )

else:
    global_mae = None
    global_rmse = None


# =====================================================
# 9. EXPORT JSON
# =====================================================

OUTPUT_DIR.mkdir(
    parents=True,
    exist_ok=True
)

with open(RESULT_FILE, "w", encoding="utf-8") as file:

    json.dump(
        results,
        file,
        indent=4,
        ensure_ascii=False
    )

metrics = {

    "modele": "Linear Regression",

    "nombre_utilisateurs_previsibles": len(results),

    "nombre_predictions_evaluees": len(all_actual),

    "mae_global": round(global_mae, 2)
    if global_mae is not None else None,

    "rmse_global": round(global_rmse, 2)
    if global_rmse is not None else None,

    "methode_evaluation": "Dernier mois reserve pour le test"

}

with open(METRICS_FILE, "w", encoding="utf-8") as file:

    json.dump(
        metrics,
        file,
        indent=4,
        ensure_ascii=False
    )


# =====================================================
# 10. RESUME FINAL
# =====================================================

print("\n" + "=" * 60)
print("             RESUME FINAL")
print("=" * 60)

print("Utilisateurs avec prevision :", len(results))
print("MAE global :", global_mae)
print("RMSE global :", global_rmse)

print("\nFichier des previsions :", RESULT_FILE)
print("Fichier des metriques :", METRICS_FILE)

print("\nFORECASTING TERMINE AVEC SUCCES.")
