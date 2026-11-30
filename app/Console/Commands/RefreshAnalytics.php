<?php

namespace App\Console\Commands;

use App\Services\Analytics\DatasetExportService;
use App\Services\Analytics\AnalyticsResultsValidator;
use App\Services\Notifications\AnomalyNotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use RuntimeException;
use Throwable;

class RefreshAnalytics extends Command
{
    protected $signature = 'analytics:refresh';

    protected $description =
        'Actualiser et publier les analyses financières de manière sécurisée';

    private const RESULT_FILES = [
        'anomalies_results.json',
        'segmentation_results.json',
        'segmentation_centroids.json',
        'forecasting_results.json',
        'forecasting_metrics.json',
    ];

    public function handle(
        DatasetExportService $exportService,
        AnalyticsResultsValidator $validator,
        AnomalyNotificationService $anomalyNotificationService
    ): int {

        $analyticsDir = storage_path(
            'app/private/analytics'
        );

        $locksDir = $analyticsDir
            . DIRECTORY_SEPARATOR . 'locks';

        $refreshLock = null;
        $pointerLock = null;
        $slotLock = null;

        try {

            // =================================================
            // 1. PREPARER LES DOSSIERS ET VERROUS
            // =================================================

            if (
                !is_dir($locksDir) &&
                !mkdir($locksDir, 0775, true) &&
                !is_dir($locksDir)
            ) {
                throw new RuntimeException(
                    "Impossible de créer : {$locksDir}"
                );
            }

            $refreshLock = $this->openLock(
                $locksDir . '/refresh.lock'
            );

            // Refuser une deuxième actualisation simultanée.
            if (!flock($refreshLock, LOCK_EX | LOCK_NB)) {

                $this->warn(
                    'Une actualisation est déjà en cours.'
                );

                return self::FAILURE;
            }

            $this->info(
                'Démarrage de l’actualisation sécurisée...'
            );

            $pointerLock = $this->openLock(
                $locksDir . '/active.lock'
            );

            // =================================================
            // 2. LIRE LE SLOT ACTIF
            // =================================================

            if (!flock($pointerLock, LOCK_SH)) {
                throw new RuntimeException(
                    'Impossible de verrouiller active.json.'
                );
            }

            try {

                $activeSlot = $this->readActiveSlot(
                    $analyticsDir
                );

            } finally {

                flock($pointerLock, LOCK_UN);

            }

            $inactiveSlot = $activeSlot === 'slot_a'
                ? 'slot_b'
                : 'slot_a';

            $this->line(
                "Slot actif : {$activeSlot}"
            );

            $this->line(
                "Slot inactif : {$inactiveSlot}"
            );

            $inactiveDir = $analyticsDir
                . DIRECTORY_SEPARATOR . $inactiveSlot;

            if (
                !is_dir($inactiveDir) &&
                !mkdir($inactiveDir, 0775, true) &&
                !is_dir($inactiveDir)
            ) {
                throw new RuntimeException(
                    "Impossible de créer : {$inactiveDir}"
                );
            }

            // =================================================
            // 3. VERROUILLER LE SLOT INACTIF
            // =================================================

            $slotLock = $this->openLock(
                $locksDir . '/' . $inactiveSlot . '.lock'
            );

            // Attendre la fin des lecteurs utilisant ce slot.
            if (!flock($slotLock, LOCK_EX)) {
                throw new RuntimeException(
                    "Impossible de verrouiller {$inactiveSlot}."
                );
            }

            // =================================================
            // 4. EXPORTER LES DATASETS MYSQL
            // =================================================

            $this->info(
                'Exportation des datasets...'
            );

            $files = $exportService->export();

            foreach ($files as $name => $file) {

                $this->line(
                    "{$name} : {$file['count']} lignes"
                );

            }

            // =================================================
            // 5. PREPARER LES CHEMINS PYTHON
            // =================================================

            $script = base_path(
                'python-analytics/main.py'
            );

            if (!is_file($script)) {
                throw new RuntimeException(
                    "Programme Python introuvable : {$script}"
                );
            }

            $python = config(
                'analytics.python',
                'python'
            );

            $inputDir = $analyticsDir
                . DIRECTORY_SEPARATOR . 'input';

            $workDir = $analyticsDir
                . DIRECTORY_SEPARATOR . 'work';

            if (
                !is_dir($workDir) &&
                !mkdir($workDir, 0775, true) &&
                !is_dir($workDir)
            ) {
                throw new RuntimeException(
                    "Impossible de créer : {$workDir}"
                );
            }

            // =================================================
            // 6. SUPPRIMER LES ANCIENS RESULTATS INACTIFS
            // =================================================

            // On ne touche jamais au slot actif.
            // On ne touche jamais à l'ancien dossier output.

            foreach (self::RESULT_FILES as $filename) {

                $path = $inactiveDir
                    . DIRECTORY_SEPARATOR . $filename;

                if (is_file($path) && !unlink($path)) {

                    throw new RuntimeException(
                        "Impossible de préparer : {$path}"
                    );

                }
            }

            // =================================================
            // 7. EXECUTER LE PIPELINE PYTHON
            // =================================================

            $this->info(
                'Exécution des modèles Data Mining...'
            );

            $result = Process::path(base_path())
                ->env([
                    'ANALYTICS_INPUT_DIR' => $inputDir,
                    'ANALYTICS_WORK_DIR' => $workDir,
                    'ANALYTICS_OUTPUT_DIR' => $inactiveDir,
                ])
                ->timeout(1800)
                ->run([
                    $python,
                    $script,
                ]);

            if (!$result->successful()) {

                throw new RuntimeException(
                    "Échec du pipeline Python :\n"
                    . $result->errorOutput()
                    . "\n"
                    . $result->output()
                );

            }

            $this->line(
                $result->output()
            );

            // =================================================
            // 8. VALIDER LES CINQ RESULTATS
            // =================================================

            $this->info(
                'Validation des fichiers JSON...'
            );

            $validator->validate($inactiveDir);

            $this->info(
                'Les cinq résultats ont passé la validation métier.'
            );

            // =================================================
            // 9. PUBLIER LE NOUVEAU SLOT
            // =================================================

            if (!flock($pointerLock, LOCK_EX)) {

                throw new RuntimeException(
                    'Impossible de verrouiller la publication.'
                );

            }

            try {

                // Vérifier que le pointeur n'a pas changé.

                $currentSlot = $this->readActiveSlot(
                    $analyticsDir
                );

                if ($currentSlot !== $activeSlot) {

                    throw new RuntimeException(
                        'Le slot actif a changé pendant le calcul.'
                    );

                }

                $this->publishSlot(
                    $analyticsDir,
                    $inactiveSlot,
                    $python
                );

            } finally {

                flock($pointerLock, LOCK_UN);

            }

            $this->info(
                "Publication réussie : {$inactiveSlot}"
            );

            // =================================================
            // 10. LIBERER LE VERROU DU SLOT
            // =================================================

            // Le nouveau slot est publié.
            // On libère le verrou pour permettre
            // la lecture des résultats Analytics.

            if (is_resource($slotLock)) {

                flock($slotLock, LOCK_UN);

                fclose($slotLock);

                $slotLock = null;

            }

            // =================================================
            // 11. ENVOYER LES NOTIFICATIONS
            // =================================================

            try {

                $nombreNotifications =
                    $anomalyNotificationService
                        ->notifyDetectedAnomalies();

                $this->info(
                    'Notifications de dépenses inhabituelles envoyées : '
                    . $nombreNotifications
                );

            } catch (Throwable $exception) {

                // Une erreur de notification ne doit pas
                // annuler la publication des analyses.

                $this->warn(
                    'Les analyses ont été publiées, mais '
                    . 'les notifications ont échoué : '
                    . $exception->getMessage()
                );

            }

            // =================================================
            // 12. TERMINER
            // =================================================

            $this->info(
                'Actualisation terminée avec succès.'
            );

            return self::SUCCESS;

        } catch (Throwable $exception) {

            $this->error(
                $exception->getMessage()
            );

            $this->warn(
                'Publication annulée : ancien slot conservé.'
            );

            return self::FAILURE;

        } finally {

            // Libération des verrous.

            if (is_resource($slotLock)) {

                flock($slotLock, LOCK_UN);

                fclose($slotLock);

            }

            if (is_resource($pointerLock)) {

                flock($pointerLock, LOCK_UN);

                fclose($pointerLock);

            }

            if (is_resource($refreshLock)) {

                flock($refreshLock, LOCK_UN);

                fclose($refreshLock);

            }

        }
    }

    // =====================================================
    // OUVERTURE D'UN FICHIER DE VERROU
    // =====================================================

    private function openLock(string $path)
    {
        $handle = fopen($path, 'c+b');

        if ($handle === false) {

            throw new RuntimeException(
                "Impossible d'ouvrir le verrou : {$path}"
            );

        }

        return $handle;
    }

    // =====================================================
    // LECTURE DU SLOT ACTIF
    // =====================================================

    private function readActiveSlot(
        string $analyticsDir
    ): string {

        $path = $analyticsDir
            . DIRECTORY_SEPARATOR . 'active.json';

        if (!is_file($path)) {

            throw new RuntimeException(
                "Fichier active.json introuvable : {$path}"
            );

        }

        $content = file_get_contents($path);

        if ($content === false) {

            throw new RuntimeException(
                'Impossible de lire active.json.'
            );

        }

        $data = json_decode(
            $content,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($data)) {

            throw new RuntimeException(
                'Structure active.json invalide.'
            );

        }

        $slot = $data['active'] ?? null;

        if (!in_array(
            $slot,
            ['slot_a', 'slot_b'],
            true
        )) {

            throw new RuntimeException(
                'Le slot actif doit être slot_a ou slot_b.'
            );

        }

        return $slot;
    }

    // =====================================================
    // PUBLICATION ATOMIQUE
    // =====================================================

    private function publishSlot(
        string $analyticsDir,
        string $slot,
        string $python
    ): void {

        $activePath = $analyticsDir
            . DIRECTORY_SEPARATOR . 'active.json';

        $temporaryPath = $analyticsDir
            . DIRECTORY_SEPARATOR . 'active.json.tmp';

        $payload = json_encode(
            ['active' => $slot],
            JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR
        );

        if (file_put_contents(
            $temporaryPath,
            $payload,
            LOCK_EX
        ) === false) {

            throw new RuntimeException(
                'Impossible de préparer active.json.tmp.'
            );

        }

        // os.replace effectue un remplacement atomique
        // sur le même système de fichiers.
        // Compatible avec notre environnement Windows.

        $replaceCode = implode("\n", [
            'import os',
            'import sys',
            'os.replace(sys.argv[1], sys.argv[2])',
        ]);

        $result = Process::path(base_path())
            ->timeout(30)
            ->run([
                $python,
                '-c',
                $replaceCode,
                $temporaryPath,
                $activePath,
            ]);

        if (!$result->successful()) {

            throw new RuntimeException(
                'Échec du remplacement de active.json : '
                . $result->errorOutput()
            );

        }
    }
}
