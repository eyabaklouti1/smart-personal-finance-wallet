<?php

namespace App\Services\Analytics;

use JsonException;
use RuntimeException;
use Throwable;

class AnalyticsResultService
{
    /**
     * Dossier principal des analyses.
     */
    private string $analyticsDirectory;

    /**
     * Dossier contenant les fichiers de verrou.
     */
    private string $locksDirectory;

    public function __construct()
    {
        $this->analyticsDirectory = storage_path(
            'app/private/analytics'
        );

        $this->locksDirectory =
            $this->analyticsDirectory
            . DIRECTORY_SEPARATOR
            . 'locks';
    }

    /**
     * Ouvrir un fichier de verrou.
     *
     * Les noms doivent être identiques à ceux
     * utilisés par RefreshAnalytics.php.
     */
    private function openLock(string $filename)
    {
        if (!is_dir($this->locksDirectory)) {
            if (
                !mkdir(
                    $this->locksDirectory,
                    0775,
                    true
                )
                && !is_dir($this->locksDirectory)
            ) {
                throw new RuntimeException(
                    'Impossible de créer le dossier des verrous.'
                );
            }
        }

        $path = $this->locksDirectory
            . DIRECTORY_SEPARATOR
            . $filename;

        $handle = fopen($path, 'c+b');

        if ($handle === false) {
            throw new RuntimeException(
                "Impossible d'ouvrir le verrou : {$filename}"
            );
        }

        return $handle;
    }

    /**
     * Identifier le slot actif.
     *
     * Cette méthode est appelée sous
     * le verrou partagé active.lock.
     */
    private function readActiveSlot(): string
    {
        $path = $this->analyticsDirectory
            . DIRECTORY_SEPARATOR
            . 'active.json';

        if (!is_file($path)) {
            throw new RuntimeException(
                'Le fichier active.json est introuvable.'
            );
        }

        $content = file_get_contents($path);

        if ($content === false) {
            throw new RuntimeException(
                'Impossible de lire active.json.'
            );
        }

        try {
            $data = json_decode(
                $content,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $exception) {
            throw new RuntimeException(
                'Le fichier active.json contient un JSON invalide.',
                0,
                $exception
            );
        }

        if (
            !is_array($data)
            || !in_array(
                $data['active'] ?? null,
                ['slot_a', 'slot_b'],
                true
            )
        ) {
            throw new RuntimeException(
                'Le slot actif doit être slot_a ou slot_b.'
            );
        }

        return $data['active'];
    }

    /**
     * Exécuter une lecture protégée.
     *
     * Ordre des verrous :
     * 1. active.lock en lecture
     * 2. verrou du slot actif en lecture
     * 3. libération de active.lock
     * 4. lecture des résultats
     * 5. libération du verrou du slot
     *
     * Cet ordre empêche le producteur de
     * réécrire un slot encore utilisé.
     */
    private function withActiveSlot(callable $callback): mixed
    {
        $pointerLock = null;
        $slotLock = null;

        try {
            $pointerLock = $this->openLock(
                'active.lock'
            );

            if (!flock($pointerLock, LOCK_SH)) {
                throw new RuntimeException(
                    'Impossible de verrouiller le pointeur actif.'
                );
            }

            $activeSlot = $this->readActiveSlot();

            $slotLock = $this->openLock(
                $activeSlot . '.lock'
            );

            if (!flock($slotLock, LOCK_SH)) {
                throw new RuntimeException(
                    "Impossible de verrouiller {$activeSlot}."
                );
            }

            // Le slot est désormais protégé.
            // Le pointeur peut être libéré.
            flock($pointerLock, LOCK_UN);
            fclose($pointerLock);
            $pointerLock = null;

            $directory = $this->analyticsDirectory
                . DIRECTORY_SEPARATOR
                . $activeSlot;

            return $callback($directory);

        } finally {
            if (is_resource($slotLock)) {
                flock($slotLock, LOCK_UN);
                fclose($slotLock);
            }

            if (is_resource($pointerLock)) {
                flock($pointerLock, LOCK_UN);
                fclose($pointerLock);
            }
        }
    }

    /**
     * Lire un fichier JSON dans le slot
     * déjà verrouillé.
     */
    private function readJsonFromDirectory(
        string $directory,
        string $filename
    ): array {
        $path = $directory
            . DIRECTORY_SEPARATOR
            . $filename;

        if (!is_file($path)) {
            return [];
        }

        $content = file_get_contents($path);

        if ($content === false) {
            throw new RuntimeException(
                "Impossible de lire le fichier : {$filename}"
            );
        }

        try {
            $data = json_decode(
                $content,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $exception) {
            throw new RuntimeException(
                "Erreur JSON dans {$filename} : "
                . $exception->getMessage(),
                0,
                $exception
            );
        }

        if (!is_array($data)) {
            throw new RuntimeException(
                "Format JSON invalide : {$filename}"
            );
        }

        return $data;
    }

    /**
     * Lire un fichier JSON du slot actif.
     */
    private function readJson(string $filename): array
    {
        return $this->withActiveSlot(
            fn (string $directory): array =>
                $this->readJsonFromDirectory(
                    $directory,
                    $filename
                )
        );
    }

    /**
     * Récupérer les anomalies détectées.
     */
    public function getAnomalies(): array
    {
        return $this->readJson(
            'anomalies_results.json'
        );
    }

    /**
     * Récupérer la segmentation K-Means.
     */
    public function getSegmentation(): array
    {
        return $this->readJson(
            'segmentation_results.json'
        );
    }

    /**
     * Récupérer les centroïdes K-Means.
     */
    public function getSegmentationCentroids(): array
    {
        return $this->readJson(
            'segmentation_centroids.json'
        );
    }

    /**
     * Récupérer les prévisions financières.
     */
    public function getForecasting(): array
    {
        return $this->readJson(
            'forecasting_results.json'
        );
    }

    /**
     * Récupérer les métriques du modèle.
     */
    public function getForecastingMetrics(): array
    {
        return $this->readJson(
            'forecasting_metrics.json'
        );
    }

    /**
     * Récupérer tous les résultats d'un utilisateur.
     *
     * Les trois fichiers sont lus depuis le même slot
     * et sous le même verrou partagé.
     */
    public function getResultsForUser(int $userId): array
    {
        return $this->withActiveSlot(
            function (string $directory) use ($userId): array {

                $anomalies = $this->readJsonFromDirectory(
                    $directory,
                    'anomalies_results.json'
                );

                $segmentation = $this->readJsonFromDirectory(
                    $directory,
                    'segmentation_results.json'
                );

                $forecasting = $this->readJsonFromDirectory(
                    $directory,
                    'forecasting_results.json'
                );

                return [
                    'anomalies' => array_values(
                        array_filter(
                            $anomalies,
                            fn ($item) =>
                                (int) ($item['user_id'] ?? 0)
                                === $userId
                        )
                    ),

                    'segmentation' => array_values(
                        array_filter(
                            $segmentation,
                            fn ($item) =>
                                (int) ($item['user_id'] ?? 0)
                                === $userId
                        )
                    ),

                    'forecasting' => array_values(
                        array_filter(
                            $forecasting,
                            fn ($item) =>
                                (int) ($item['user_id'] ?? 0)
                                === $userId
                        )
                    ),
                ];
            }
        );
    }

    /**
     * Récupérer toutes les statistiques
     * pour le dashboard administrateur.
     *
     * Tous les fichiers sont lus depuis
     * une seule version publiée.
     */
    public function getAdminAnalytics(): array
    {
        return $this->withActiveSlot(
            function (string $directory): array {

                $anomalies = $this->readJsonFromDirectory(
                    $directory,
                    'anomalies_results.json'
                );

                $segmentation = $this->readJsonFromDirectory(
                    $directory,
                    'segmentation_results.json'
                );

                $forecasting = $this->readJsonFromDirectory(
                    $directory,
                    'forecasting_results.json'
                );

                $forecastingMetrics =
                    $this->readJsonFromDirectory(
                        $directory,
                        'forecasting_metrics.json'
                    );

                return [
                    'totalAnomalies' => count(
                        array_filter(
                            $anomalies,
                            fn ($item) =>
                                ($item['is_anomaly'] ?? false)
                                === true
                        )
                    ),

                    'totalUsersAnalyzed' =>
                        count($segmentation),

                    'totalForecasts' =>
                        count($forecasting),

                    'anomalies' => $anomalies,

                    'segmentation' => $segmentation,

                    'forecasting' => $forecasting,

                    'forecastingMetrics' =>
                        $forecastingMetrics,
                ];
            }
        );
    }
}
