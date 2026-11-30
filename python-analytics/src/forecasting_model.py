
import os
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

INPUT_FILE = WORK_DIR / "forecasting_cleaned.json"

RESULT_FILE = OUTPUT_DIR / "forecasting_results.json"

METRICS_FILE = OUTPUT_DIR / "forecasting_metrics.json"


# =====================================================
# 2. CHARGEMENT DES DONNEES
# =====================================================

def load_data():

    if not INPUT_FILE.is_file():
        raise FileNotFoundError(
            f"Fichier introuvable : {INPUT_FILE}"
        )

    with open(INPUT_FILE, "r", encoding="utf-8") as file:
        data = json.load(file)

    if not isinstance(data, list):
        raise ValueError(
            "Le fichier forecasting_cleaned.json "
            "doit contenir une liste JSON."
        )

    df = pd.DataFrame(data)

    required_columns = [
        "user_id",
        "mois",
        "total_depenses"
    ]

    if df.empty:
        return pd.DataFrame(columns=required_columns)

    for column in required_columns:
        if column not in df.columns:
            raise ValueError(
                f"Colonne manquante : {column}"
            )

    return df


# =====================================================
# 3. PREPARATION DES DONNEES
# =====================================================

def prepare_data(df):

    if df.empty:
        return df

    df["mois"] = pd.to_datetime(
        df["mois"].astype(str) + "-01",
        errors="coerce"
    )

    df["total_depenses"] = pd.to_numeric(
        df["total_depenses"],
        errors="coerce"
    )

    df["user_id"] = pd.to_numeric(
        df["user_id"],
        errors="coerce"
    )

    df = df.dropna(
        subset=["user_id", "mois", "total_depenses"]
    )

    df = (
        df.groupby(["user_id", "mois"], as_index=False)
        ["total_depenses"]
        .sum()
    )

    return df


# =====================================================
# 4. APPRENTISSAGE ET PREVISION
# =====================================================

def calculate_forecasts(df):

    results = []
    all_actual = []
    all_predicted = []

    for user_id, group in df.groupby("user_id"):

        group = group.sort_values("mois").copy()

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

        if n < 3:
            print(
                "Historique insuffisant. Prevision ignoree."
            )
            continue

        X = np.arange(n).reshape(-1, 1)
        y = monthly.to_numpy(dtype=float)

        user_mae = None
        user_rmse = None

        # Evaluation temporelle
        if n >= 4:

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
            print(
                "Evaluation non disponible : "
                "historique trop court."
            )

        # Apprentissage final
        model = LinearRegression()

        model.fit(X, y)

        next_month_index = np.array([[n]])

        prediction = model.predict(
            next_month_index
        )[0]

        prediction = max(0, float(prediction))

        forecast_month = (
            monthly.index[-1] + pd.DateOffset(months=1)
        ).strftime("%Y-%m")

        last_month = monthly.index[-1].strftime("%Y-%m")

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
                    "total_depenses": round(
                        float(value), 2
                    )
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
        print(
            "Depenses prevues :",
            round(prediction, 2)
        )

    return results, all_actual, all_predicted


# =====================================================
# 5. EVALUATION GLOBALE
# =====================================================

def calculate_metrics(results, all_actual, all_predicted):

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

    metrics = {

        "modele": "Linear Regression",

        "nombre_utilisateurs_previsibles": len(results),

        "nombre_predictions_evaluees": len(all_actual),

        "mae_global": round(global_mae, 2)
        if global_mae is not None else None,

        "rmse_global": round(global_rmse, 2)
        if global_rmse is not None else None,

        "methode_evaluation":
            "Dernier mois reserve pour le test"
    }

    return metrics


# =====================================================
# 6. EXPORT JSON
# =====================================================

def export_results(results, metrics):

    OUTPUT_DIR.mkdir(
        parents=True,
        exist_ok=True
    )

    with open(
        RESULT_FILE,
        "w",
        encoding="utf-8"
    ) as file:

        json.dump(
            results,
            file,
            indent=4,
            ensure_ascii=False
        )

    with open(
        METRICS_FILE,
        "w",
        encoding="utf-8"
    ) as file:

        json.dump(
            metrics,
            file,
            indent=4,
            ensure_ascii=False
        )

    print("\nFichier des previsions :", RESULT_FILE)
    print("Fichier des metriques :", METRICS_FILE)


# =====================================================
# 7. EXECUTION PRINCIPALE
# =====================================================

def main():

    print("=" * 60)
    print("       FINANCIAL EXPENSE FORECASTING")
    print("=" * 60)

    df = load_data()

    print("\nDataset charge avec succes.")
    print("Nombre de lignes :", len(df))

    if df.empty:
        print("Aucun historique disponible.")
        print("Nombre d'utilisateurs : 0")
    else:
        print(
            "Nombre d'utilisateurs :",
            df["user_id"].nunique()
        )

    df = prepare_data(df)

    print("\nPreparation des donnees terminee.")

    results, all_actual, all_predicted = (
        calculate_forecasts(df)
    )

    metrics = calculate_metrics(
        results,
        all_actual,
        all_predicted
    )

    export_results(results, metrics)

    print("\n" + "=" * 60)
    print("             RESUME FINAL")
    print("=" * 60)

    print(
        "Utilisateurs avec prevision :",
        len(results)
    )
    print("MAE global :", metrics["mae_global"])
    print("RMSE global :", metrics["rmse_global"])

    print("\nFORECASTING TERMINE AVEC SUCCES.")


if __name__ == "__main__":
    main()
