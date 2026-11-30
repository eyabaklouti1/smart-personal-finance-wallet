
import subprocess
import sys
from pathlib import Path


# Racine du dossier Python
PYTHON_ROOT = Path(__file__).resolve().parent

# Dossier contenant les scripts
SCRIPTS_DIR = PYTHON_ROOT / "src"

# Ordre obligatoire d'exécution
SCRIPTS = [
    "preprocessing.py",
    "anomaly_detection.py",
    "kmeans_segmentation.py",
    "forecasting_model.py",
]


def run_script(script_name):
    script_path = SCRIPTS_DIR / script_name

    if not script_path.is_file():
        raise FileNotFoundError(
            f"Script introuvable : {script_path}"
        )

    print(
        f"\n========== {script_name} ==========",
        flush=True
    )

    # Utilise le même environnement Python que main.py
    subprocess.run(
        [sys.executable, str(script_path)],
        cwd=str(PYTHON_ROOT),
        check=True
    )

    print(
        f"Terminé : {script_name}",
        flush=True
    )


def main():
    print("=" * 55)
    print("     ACTUALISATION DES MODELES DATA MINING")
    print("=" * 55)

    try:
        for script_name in SCRIPTS:
            run_script(script_name)

        print("\nTous les scripts ont été exécutés.")
        return 0

    except (
        subprocess.CalledProcessError,
        FileNotFoundError,
        OSError
    ) as error:

        print(
            f"\nErreur pendant le pipeline : {error}",
            file=sys.stderr
        )

        return 1


if __name__ == "__main__":
    sys.exit(main())
