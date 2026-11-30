
import os
import subprocess
import sys
from pathlib import Path


# =====================================================
# 1. CONFIGURATION
# =====================================================

PYTHON_ROOT = Path(__file__).resolve().parent

PROJECT_ROOT = PYTHON_ROOT.parent

SCRIPTS_DIR = PYTHON_ROOT / "src"

ANALYTICS_DIR = (
    PROJECT_ROOT
    / "storage"
    / "app"
    / "private"
    / "analytics"
)

INPUT_DIR = Path(
    os.environ.get(
        "ANALYTICS_INPUT_DIR",
        str(ANALYTICS_DIR / "input")
    )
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

SCRIPTS = [
    "preprocessing.py",
    "anomaly_detection.py",
    "kmeans_segmentation.py",
    "forecasting_model.py",
]


# =====================================================
# 2. VERIFICATION DES DOSSIERS
# =====================================================

def prepare_directories():

    if not INPUT_DIR.is_dir():
        raise FileNotFoundError(
            f"Dossier d'entree introuvable : {INPUT_DIR}"
        )

    if WORK_DIR.resolve() == OUTPUT_DIR.resolve():
        raise ValueError(
            "ANALYTICS_WORK_DIR et ANALYTICS_OUTPUT_DIR "
            "doivent etre differents pour une execution securisee."
        )

    if OUTPUT_DIR.resolve() == INPUT_DIR.resolve():
        raise ValueError(
            "Le dossier de sortie ne peut pas etre "
            "le dossier des datasets d'entree."
        )

    WORK_DIR.mkdir(
        parents=True,
        exist_ok=True
    )

    OUTPUT_DIR.mkdir(
        parents=True,
        exist_ok=True
    )

    print("\nDossiers configures :", flush=True)
    print("Input :", INPUT_DIR, flush=True)
    print("Work :", WORK_DIR, flush=True)
    print("Output :", OUTPUT_DIR, flush=True)


# =====================================================
# 3. EXECUTION D'UN SCRIPT
# =====================================================

def run_script(script_name, environment):

    script_path = SCRIPTS_DIR / script_name

    if not script_path.is_file():
        raise FileNotFoundError(
            f"Script introuvable : {script_path}"
        )

    print(
        f"\n========== {script_name} ==========",
        flush=True
    )

    subprocess.run(
        [sys.executable, str(script_path)],
        cwd=str(PYTHON_ROOT),
        env=environment,
        check=True
    )

    print(
        f"Termine : {script_name}",
        flush=True
    )


# =====================================================
# 4. PIPELINE PRINCIPAL
# =====================================================

def main():

    print("=" * 55)
    print("     ACTUALISATION DES MODELES DATA MINING")
    print("=" * 55)

    try:

        prepare_directories()

        environment = os.environ.copy()

        environment["ANALYTICS_INPUT_DIR"] = str(
            INPUT_DIR.resolve()
        )

        environment["ANALYTICS_WORK_DIR"] = str(
            WORK_DIR.resolve()
        )

        environment["ANALYTICS_OUTPUT_DIR"] = str(
            OUTPUT_DIR.resolve()
        )

        for script_name in SCRIPTS:
            run_script(
                script_name,
                environment
            )

        print(
            "\nTous les scripts ont ete executes.",
            flush=True
        )

        return 0

    except (
        subprocess.CalledProcessError,
        FileNotFoundError,
        ValueError,
        OSError
    ) as error:

        print(
            f"\nErreur pendant le pipeline : {error}",
            file=sys.stderr,
            flush=True
        )

        return 1


if __name__ == "__main__":
    sys.exit(main())
