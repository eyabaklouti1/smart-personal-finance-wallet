<?php

namespace App\Services\Analytics;

use JsonException;
use RuntimeException;

class AnalyticsResultsValidator
{
    private const FILES = [
        'anomalies_results.json',
        'segmentation_results.json',
        'segmentation_centroids.json',
        'forecasting_results.json',
        'forecasting_metrics.json',
    ];

    private const SEGMENTATION_FEATURES = [
        'revenu_mensuel',
        'depenses_moyennes',
        'taux_epargne',
        'nombre_transactions',
        'depense_moyenne',
    ];

    /**
     * Valider tous les résultats d'un slot.
     */
    public function validate(string $directory): void
    {
        $data = [];

        foreach (self::FILES as $filename) {
            $path = $directory
                . DIRECTORY_SEPARATOR
                . $filename;

            if (!is_file($path)) {
                throw new RuntimeException(
                    "Fichier manquant : {$filename}"
                );
            }

            $content = file_get_contents($path);

            if ($content === false || trim($content) === '') {
                throw new RuntimeException(
                    "Fichier vide ou illisible : {$filename}"
                );
            }

            try {
                $data[$filename] = json_decode(
                    $content,
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );
            } catch (JsonException $exception) {
                throw new RuntimeException(
                    "JSON invalide dans {$filename} : "
                    . $exception->getMessage()
                );
            }
        }

        $this->validateAnomalies(
            $data['anomalies_results.json']
        );

        $this->validateSegmentation(
            $data['segmentation_results.json'],
            $data['segmentation_centroids.json']
        );

        $this->validateForecasting(
            $data['forecasting_results.json'],
            $data['forecasting_metrics.json']
        );
    }

    /**
     * Vérifier une liste JSON.
     */
    private function assertList(
        mixed $value,
        string $name
    ): void {
        if (!is_array($value) || !array_is_list($value)) {
            throw new RuntimeException(
                "{$name} doit contenir une liste JSON."
            );
        }
    }

    /**
     * Vérifier un objet JSON.
     */
    private function assertObject(
        mixed $value,
        string $name
    ): void {
        if (!is_array($value) || array_is_list($value)) {
            throw new RuntimeException(
                "{$name} doit contenir un objet JSON."
            );
        }
    }

    /**
     * Vérifier un nombre fini.
     */
    private function assertNumber(
        mixed $value,
        string $name,
        bool $nonNegative = false
    ): void {
        if (
            (!is_int($value) && !is_float($value))
            || !is_finite((float) $value)
        ) {
            throw new RuntimeException(
                "{$name} doit être un nombre valide."
            );
        }

        if ($nonNegative && $value < 0) {
            throw new RuntimeException(
                "{$name} ne peut pas être négatif."
            );
        }
    }

    /**
     * Vérifier un identifiant positif.
     */
    private function assertId(
        mixed $value,
        string $name
    ): void {
        if (!is_int($value) || $value <= 0) {
            throw new RuntimeException(
                "{$name} doit être un entier positif."
            );
        }
    }

    /**
     * Vérifier une chaîne non vide.
     */
    private function assertString(
        mixed $value,
        string $name
    ): void {
        if (!is_string($value) || trim($value) === '') {
            throw new RuntimeException(
                "{$name} doit être une chaîne non vide."
            );
        }
    }

    /**
     * Vérifier une date au format YYYY-MM.
     */
    private function assertMonth(
        mixed $value,
        string $name
    ): void {
        if (
            !is_string($value)
            || !preg_match(
                '/^\d{4}-(0[1-9]|1[0-2])$/',
                $value
            )
        ) {
            throw new RuntimeException(
                "{$name} doit être au format YYYY-MM."
            );
        }
    }

    /**
     * Vérifier les résultats Isolation Forest.
     */
    private function validateAnomalies(
        mixed $records
    ): void {
        $this->assertList(
            $records,
            'anomalies_results.json'
        );

        $transactionIds = [];

        foreach ($records as $index => $row) {
            $name = "Anomalie ligne {$index}";

            $this->assertObject($row, $name);

            $this->assertId(
                $row['transaction_id'] ?? null,
                "{$name}.transaction_id"
            );

            $this->assertId(
                $row['user_id'] ?? null,
                "{$name}.user_id"
            );

            $this->assertNumber(
                $row['montant'] ?? null,
                "{$name}.montant",
                true
            );

            if ($row['montant'] <= 0) {
                throw new RuntimeException(
                    "{$name}.montant doit être positif."
                );
            }

            $this->assertString(
                $row['categorie'] ?? null,
                "{$name}.categorie"
            );

            $this->assertString(
                $row['date'] ?? null,
                "{$name}.date"
            );

            $this->assertNumber(
                $row['anomaly_score'] ?? null,
                "{$name}.anomaly_score"
            );

            if (!is_bool($row['is_anomaly'] ?? null)) {
                throw new RuntimeException(
                    "{$name}.is_anomaly doit être un booléen."
                );
            }

            $expectedStatus = $row['is_anomaly']
                ? 'anomalie'
                : 'normal';

            if (($row['statut'] ?? null) !== $expectedStatus) {
                throw new RuntimeException(
                    "{$name}.statut est incohérent."
                );
            }

            $id = $row['transaction_id'];

            if (isset($transactionIds[$id])) {
                throw new RuntimeException(
                    "Transaction dupliquée : {$id}"
                );
            }

            $transactionIds[$id] = true;
        }
    }

    /**
     * Vérifier la segmentation et ses centroïdes.
     */
    private function validateSegmentation(
        mixed $records,
        mixed $centroids
    ): void {
        $this->assertList(
            $records,
            'segmentation_results.json'
        );

        $this->assertList(
            $centroids,
            'segmentation_centroids.json'
        );

        // Aucun utilisateur analysable.
        if ($records === []) {
            if ($centroids !== []) {
                throw new RuntimeException(
                    'Des centroïdes existent sans segmentation.'
                );
            }

            return;
        }

        $userIds = [];
        $clusterCounts = [];

        foreach ($records as $index => $row) {
            $name = "Segmentation ligne {$index}";

            $this->assertObject($row, $name);

            $this->assertId(
                $row['user_id'] ?? null,
                "{$name}.user_id"
            );

            foreach (self::SEGMENTATION_FEATURES as $feature) {
                $this->assertNumber(
                    $row[$feature] ?? null,
                    "{$name}.{$feature}"
                );
            }

            $cluster = $row['cluster_id'] ?? null;

            if (!is_int($cluster) || !in_array(
                $cluster,
                [0, 1],
                true
            )) {
                throw new RuntimeException(
                    "{$name}.cluster_id invalide."
                );
            }

            if (
                ($row['segment'] ?? null)
                !== 'Segment ' . ($cluster + 1)
            ) {
                throw new RuntimeException(
                    "{$name}.segment incohérent."
                );
            }

            $id = $row['user_id'];

            if (isset($userIds[$id])) {
                throw new RuntimeException(
                    "Utilisateur segmenté deux fois : {$id}"
                );
            }

            $userIds[$id] = true;

            $clusterCounts[$cluster] =
                ($clusterCounts[$cluster] ?? 0) + 1;
        }

        if (count($centroids) !== 2) {
            throw new RuntimeException(
                'La segmentation doit produire deux centroïdes.'
            );
        }

        $seenClusters = [];

        foreach ($centroids as $index => $row) {
            $name = "Centroïde {$index}";

            $this->assertObject($row, $name);

            $cluster = $row['cluster_id'] ?? null;

            if (!is_int($cluster) || !in_array(
                $cluster,
                [0, 1],
                true
            )) {
                throw new RuntimeException(
                    "{$name}.cluster_id invalide."
                );
            }

            if (isset($seenClusters[$cluster])) {
                throw new RuntimeException(
                    "Centroïde dupliqué : {$cluster}"
                );
            }

            $seenClusters[$cluster] = true;

            if (
                ($row['segment'] ?? null)
                !== 'Segment ' . ($cluster + 1)
            ) {
                throw new RuntimeException(
                    "{$name}.segment incohérent."
                );
            }

            $expectedCount = $clusterCounts[$cluster] ?? 0;

            if (
                ($row['nombre_utilisateurs'] ?? null)
                !== $expectedCount
            ) {
                throw new RuntimeException(
                    "{$name}.nombre_utilisateurs incohérent."
                );
            }

            $center = $row['centroid'] ?? null;

            $this->assertObject(
                $center,
                "{$name}.centroid"
            );

            foreach (self::SEGMENTATION_FEATURES as $feature) {
                $this->assertNumber(
                    $center[$feature] ?? null,
                    "{$name}.centroid.{$feature}"
                );
            }
        }
    }

    /**
     * Vérifier les prévisions et leurs métriques.
     */
    private function validateForecasting(
        mixed $records,
        mixed $metrics
    ): void {
        $this->assertList(
            $records,
            'forecasting_results.json'
        );

        $this->assertObject(
            $metrics,
            'forecasting_metrics.json'
        );

        if (($metrics['modele'] ?? null) !== 'Linear Regression') {
            throw new RuntimeException(
                'Nom du modèle de prévision invalide.'
            );
        }

        if (
            ($metrics['nombre_utilisateurs_previsibles'] ?? null)
            !== count($records)
        ) {
            throw new RuntimeException(
                'Compteur des utilisateurs prévisibles incohérent.'
            );
        }

        $evaluatedCount = $metrics[
            'nombre_predictions_evaluees'
        ] ?? null;

        if (!is_int($evaluatedCount) || $evaluatedCount < 0) {
            throw new RuntimeException(
                'Nombre de prédictions évaluées invalide.'
            );
        }

        foreach (['mae_global', 'rmse_global'] as $key) {
            $value = $metrics[$key] ?? null;

            if ($value !== null) {
                $this->assertNumber(
                    $value,
                    "Métriques.{$key}",
                    true
                );
            }
        }

        if ($evaluatedCount === 0) {
            if (
                ($metrics['mae_global'] ?? null) !== null
                || ($metrics['rmse_global'] ?? null) !== null
            ) {
                throw new RuntimeException(
                    'Des métriques existent sans évaluation.'
                );
            }
        } else {
            if (
                ($metrics['mae_global'] ?? null) === null
                || ($metrics['rmse_global'] ?? null) === null
            ) {
                throw new RuntimeException(
                    'Métriques manquantes malgré les évaluations.'
                );
            }
        }

        $userIds = [];
        $expectedEvaluations = 0;

        foreach ($records as $index => $row) {
            $name = "Prévision ligne {$index}";

            $this->assertObject($row, $name);

            $this->assertId(
                $row['user_id'] ?? null,
                "{$name}.user_id"
            );

            $id = $row['user_id'];

            if (isset($userIds[$id])) {
                throw new RuntimeException(
                    "Prévision dupliquée pour l'utilisateur {$id}."
                );
            }

            $userIds[$id] = true;

            $this->assertMonth(
                $row['dernier_mois_observe'] ?? null,
                "{$name}.dernier_mois_observe"
            );

            $this->assertMonth(
                $row['mois_previsionnel'] ?? null,
                "{$name}.mois_previsionnel"
            );

            $this->assertNumber(
                $row['depenses_previsionnelles'] ?? null,
                "{$name}.depenses_previsionnelles",
                true
            );

            $history = $row['depenses_historiques'] ?? null;

            $this->assertList(
                $history,
                "{$name}.depenses_historiques"
            );

            if (count($history) < 3) {
                throw new RuntimeException(
                    "{$name} possède moins de trois mois d'historique."
                );
            }

            $previousMonth = null;

            foreach ($history as $historyIndex => $item) {
                $itemName = "{$name}.historique.{$historyIndex}";

                $this->assertObject(
                    $item,
                    $itemName
                );

                $this->assertMonth(
                    $item['mois'] ?? null,
                    "{$itemName}.mois"
                );

                $this->assertNumber(
                    $item['total_depenses'] ?? null,
                    "{$itemName}.total_depenses",
                    true
                );

                $month = $item['mois'];

                if (
                    $previousMonth !== null
                    && $month <= $previousMonth
                ) {
                    throw new RuntimeException(
                        "{$name} contient des mois non ordonnés."
                    );
                }

                $previousMonth = $month;
            }

            if (
                $previousMonth
                !== $row['dernier_mois_observe']
            ) {
                throw new RuntimeException(
                    "{$name}.dernier_mois_observe incohérent."
                );
            }

            $expectedNextMonth = date(
                'Y-m',
                strtotime(
                    $row['dernier_mois_observe'] . '-01 +1 month'
                )
            );

            if (
                $row['mois_previsionnel']
                !== $expectedNextMonth
            ) {
                throw new RuntimeException(
                    "{$name}.mois_previsionnel incohérent."
                );
            }

            $evaluation = $row['evaluation'] ?? null;

            $this->assertObject(
                $evaluation,
                "{$name}.evaluation"
            );

            foreach (['mae', 'rmse'] as $key) {
                $value = $evaluation[$key] ?? null;

                if ($value !== null) {
                    $this->assertNumber(
                        $value,
                        "{$name}.evaluation.{$key}",
                        true
                    );
                }
            }

            if (count($history) >= 4) {
                $expectedEvaluations++;

                if (
                    ($evaluation['mae'] ?? null) === null
                    || ($evaluation['rmse'] ?? null) === null
                ) {
                    throw new RuntimeException(
                        "{$name} : évaluation manquante."
                    );
                }
            } else {
                if (
                    ($evaluation['mae'] ?? null) !== null
                    || ($evaluation['rmse'] ?? null) !== null
                ) {
                    throw new RuntimeException(
                        "{$name} : évaluation inattendue."
                    );
                }
            }
        }

        if ($evaluatedCount !== $expectedEvaluations) {
            throw new RuntimeException(
                'Nombre de prédictions évaluées incohérent.'
            );
        }
    }
}
