<?php

namespace App\Console\Commands;

use App\Services\Analytics\DatasetExportService;
use Illuminate\Console\Command;
use Throwable;

class ExportAnalyticsDatasets extends Command
{
    protected $signature = 'analytics:export';

    protected $description =
        'Exporter les datasets financiers pour Python';

    public function handle(
        DatasetExportService $exportService
    ): int {

        try {
            $files = $exportService->export();

            foreach ($files as $name => $file) {
                $this->info(
                    "{$name} : {$file['count']} lignes"
                );

                $this->line($file['path']);
            }

            $this->info(
                'Export des datasets terminé avec succès.'
            );

            return self::SUCCESS;

        } catch (Throwable $exception) {

            $this->error(
                $exception->getMessage()
            );

            return self::FAILURE;
        }
    }
}
