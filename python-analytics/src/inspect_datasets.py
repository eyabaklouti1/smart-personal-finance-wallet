
import json
from pathlib import Path

PROJECT_ROOT = Path(__file__).resolve().parents[2]

DATA_DIR = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
    / "output"
)

FILES = [
    "anomalies_cleaned.json",
    "segmentation_cleaned.json",
    "forecasting_cleaned.json",
]

for filename in FILES:
    print("\n" + "=" * 60)
    print(f"DATASET : {filename}")
    print("=" * 60)

    path = DATA_DIR / filename

    with open(path, "r", encoding="utf-8") as file:
        data = json.load(file)

    if isinstance(data, dict):
        print("Structure : dictionnaire")
        print("Clés :", list(data.keys()))

        for key, value in data.items():
            if isinstance(value, list):
                print(f"\n{key} : {len(value)} lignes")
                if value:
                    print("Première ligne :", value[0])
            else:
                print(f"{key} :", value)

    elif isinstance(data, list):
        print("Structure : liste")
        print("Nombre de lignes :", len(data))

        if data:
            print("Colonnes :", list(data[0].keys()))
            print("Première ligne :", data[0])

    print("\nLecture terminée.")
