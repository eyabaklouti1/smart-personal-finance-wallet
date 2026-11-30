<?php

namespace App\Console\Commands;

use App\Services\Analytics\DatasetExportService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Throwable;

class RefreshAnalytics extends Command
{
    protected $signature = 'analytics:refresh';

    protected $description =
        'Actualiser les analyses financières';

    public function handle(
        DatasetExportService $exportService
    ): int {
        try {
            $this->info(
                'Démarrage de l’actualisation...'
            );

            // 1. Exportation des données MySQL
            $this->info('Exportation des datasets...');

            $files = $exportService->export();

            foreach ($files as $name => $file) {
                $this->line(
                    "{$name} : {$file['count']} lignes"
                );
            }

            // 2. Localiser le programme Python
            $script = base_path(
                'python-analytics/main.py'
            );

            if (!is_file($script)) {
                throw new \RuntimeException(
                    "Programme Python introuvable : {$script}"
                );
            }

            // 3. Interpréteur Python configurable
            $python = config(
                'analytics.python',
                'python'
            );

            // 4. Exécuter le pipeline
            $this->info(
                'Exécution des modèles Data Mining...'
            );

            $result = Process::path(base_path())
                ->timeout(1800)
                ->run([
                    $python,
                    $script,
                ]);

            if (!$result->successful()) {
                throw new \RuntimeException(
                    "Échec du pipeline Python :\n"
                    . $result->errorOutput()
                    . "\n"
                    . $result->output()
                );
            }

            $this->line($result->output());

            $this->info(
                'Actualisation terminée avec succès.'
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
