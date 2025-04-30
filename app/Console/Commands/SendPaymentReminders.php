<?php
// app/Console/Commands/SendPaymentReminders.php
namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendPaymentReminders extends Command
{
    protected $signature = 'payments:send-reminders {days=3 : Days before due date to send reminder}';
    protected $description = 'Send reminders for upcoming payments';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $days = $this->argument('days');
        $reminderDate = Carbon::now()->addDays($days)->format('Y-m-d');

        $this->info("Sending reminders for payments due on {$reminderDate}");

        $upcomingPayments = Payment::with(['contract', 'payer'])
            ->where('status', 'pending')
            ->whereDate('due_date', $reminderDate)
            ->get();

        $this->info("Found {$upcomingPayments->count()} upcoming payments");

        $sent = 0;
        $failed = 0;

        foreach ($upcomingPayments as $payment) {
            try {
                // Get user and contract details
                $tenant = $payment->payer;
                $contractNumber = $payment->contract->contract_number;

                // Send reminder notification
                $result = $this->notificationService->sendPaymentReminderNotification(
                    $tenant,
                    $contractNumber,
                    $payment->amount,
                    $payment->due_date
                );

                if ($result) {
                    $sent++;
                    $this->info("Reminder sent for payment ID: {$payment->id}");
                } else {
                    $failed++;
                    $this->error("Failed to send reminder for payment ID: {$payment->id}");
                }
            } catch (\Exception $e) {
                $failed++;
                $this->error("Exception when sending reminder for payment ID: {$payment->id}");
                Log::error('Payment reminder exception', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Log the final results
        $this->line('');
        $this->info("Payment reminder process completed.");
        $this->info("Summary: {$sent} reminders sent successfully, {$failed} failed");

        // Update payment records to mark as reminded
        if ($sent > 0) {
            $this->updatePaymentRemindersStatus($upcomingPayments);
        }

        // Return success/fail count for potential use in calling scripts
        return [
            'sent' => $sent,
            'failed' => $failed,
            'total' => $upcomingPayments->count()
        ];
    }

    /**
     * Update payment records to indicate reminders were sent
     *
     * @param \Illuminate\Database\Eloquent\Collection $payments
     * @return void
     */
    protected function updatePaymentRemindersStatus($payments)
    {
        foreach ($payments as $payment) {
            try {
                $payment->reminder_sent_at = Carbon::now();
                $payment->save();
            } catch (\Exception $e) {
                $this->warn("Could not update reminder status for payment ID: {$payment->id}");
                Log::error('Payment status update error', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("Payment reminder statuses updated in database");
    }
}
