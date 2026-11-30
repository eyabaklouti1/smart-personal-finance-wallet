<?php

namespace App\Services\Notifications;

use App\Models\Transaction;
use App\Models\User;
use App\Notifications\DepenseInhabituelleNotification;
use App\Services\Analytics\AnalyticsResultService;
use Illuminate\Support\Facades\DB;

class AnomalyNotificationService
{
    public function __construct(
        private readonly AnalyticsResultService $analyticsResultService
    ) {}

    /**
     * Envoyer les notifications pour les anomalies
     * détectées dans le slot Analytics actif.
     */
    public function notifyDetectedAnomalies(): int
    {
        $anomalies = $this->analyticsResultService
            ->getAnomalies();

        $notificationsEnvoyees = 0;

        foreach ($anomalies as $anomalie) {

            // Ignorer les transactions normales.
            if (($anomalie['is_anomaly'] ?? false) !== true) {
                continue;
            }

            $transactionId = filter_var(
                $anomalie['transaction_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $userId = filter_var(
                $anomalie['user_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $transactionId === false ||
                $transactionId === null ||
                $userId === false ||
                $userId === null ||
                $transactionId <= 0 ||
                $userId <= 0 ||
                !isset($anomalie['montant']) ||
                !is_numeric($anomalie['montant'])
            ) {
                continue;
            }

            DB::transaction(function () use (
                $transactionId,
                $userId,
                &$notificationsEnvoyees
            ) {

                // Verrouiller l'utilisateur pour éviter
                // deux notifications simultanées.
                $user = User::query()
                    ->whereKey($userId)
                    ->lockForUpdate()
                    ->first();

                if (!$user) {
                    return;
                }

                // Vérifier que la transaction existe
                // et appartient bien à cet utilisateur.
                $transaction = Transaction::query()
                    ->whereKey($transactionId)
                    ->where('user_id', $userId)
                    ->first();

                if (!$transaction) {
                    return;
                }

                // Ne pas notifier deux fois la même
                // transaction au même utilisateur.
                $dejaNotifie = $user
                    ->notifications()
                    ->where(
                        'type',
                        DepenseInhabituelleNotification::class
                    )
                    ->where(
                        'data->transaction_id',
                        $transactionId
                    )
                    ->exists();

                if ($dejaNotifie) {
                    return;
                }

                // Envoyer la notification.
                $user->notify(
                    new DepenseInhabituelleNotification(
                        $transactionId,
                        (float) $transaction->montant
                    )
                );

                $notificationsEnvoyees++;
            });
        }

        return $notificationsEnvoyees;
    }
}
