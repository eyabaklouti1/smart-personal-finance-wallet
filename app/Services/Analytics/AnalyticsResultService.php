<?php

namespace App\Services\Analytics;

use RuntimeException;
use JsonException;

class AnalyticsResultService
{
    /**
     * Dossier contenant les résultats Python.
     */
    private string $outputDirectory;

    public function __construct()
    {
        $this->outputDirectory = storage_path(
            'app/private/analytics/output'
        );
    }

    /**
     * Lire un fichier JSON.
     */
    private function readJson(string $filename): array
    {
        $path = $this->outputDirectory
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
        } catch (JsonException $e) {
            throw new RuntimeException(
                "Erreur JSON dans {$filename} : "
                . $e->getMessage()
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
     */
    public function getResultsForUser(int $userId): array
    {
        $anomalies = array_values(
            array_filter(
                $this->getAnomalies(),
                fn ($item) =>
                    (int) ($item['user_id'] ?? 0) === $userId
            )
        );

        $segmentation = array_values(
            array_filter(
                $this->getSegmentation(),
                fn ($item) =>
                    (int) ($item['user_id'] ?? 0) === $userId
            )
        );

        $forecasting = array_values(
            array_filter(
                $this->getForecasting(),
                fn ($item) =>
                    (int) ($item['user_id'] ?? 0) === $userId
            )
        );

        return [
            'anomalies' => $anomalies,
            'segmentation' => $segmentation,
            'forecasting' => $forecasting,
        ];
    }

    /**
     * Récupérer toutes les statistiques
     * pour le dashboard administrateur.
     */
    public function getAdminAnalytics(): array
    {
        $anomalies = $this->getAnomalies();
        $segmentation = $this->getSegmentation();
        $forecasting = $this->getForecasting();

        return [
            'totalAnomalies' => count(array_filter(
                $anomalies,
                fn ($item) => ($item['is_anomaly'] ?? false) === true
            )),

            'totalUsersAnalyzed' => count($segmentation),

            'totalForecasts' => count($forecasting),

            'anomalies' => $anomalies,

            'segmentation' => $segmentation,

            'forecasting' => $forecasting,

            'forecastingMetrics' =>
                $this->getForecastingMetrics(),
        ];
    }
}
