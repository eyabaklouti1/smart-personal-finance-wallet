<?php

namespace App\Services\Analytics;

use Illuminate\Support\Facades\Storage;

class DatasetExportService
{
    public function __construct(
        private readonly AnalyticsDataService $analyticsDataService
    ) {}

    /**
     * Exporter les trois datasets au format JSON.
     */
    public function export(): array
    {
        $datasets = $this->analyticsDataService
            ->getDatasets();

        $files = [];

        foreach ([
            'anomalies',
            'segmentation',
            'forecasting',
        ] as $name) {

            $path = "analytics/input/{$name}.json";

            $json = json_encode(
                $datasets[$name],
                JSON_PRETTY_PRINT
                | JSON_UNESCAPED_UNICODE
                | JSON_THROW_ON_ERROR
            );

            $success = Storage::disk('local')
                ->put($path, $json);

            if (! $success) {
                throw new \RuntimeException(
                    "Impossible d'exporter {$name}.json"
                );
            }

            $files[$name] = [
                'path' => Storage::disk('local')
                    ->path($path),
                'count' => count($datasets[$name]),
            ];
        }

        return $files;
    }
}
