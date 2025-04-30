<?php
// app/Services/NotificationService.php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendContractStatusNotification(User $user, $contractNumber, $status, $details = null)
    {
        try {
            // Send email notification
            Mail::send('emails.contract_status', [
                'user' => $user,
                'contractNumber' => $contractNumber,
                'status' => $status,
                'details' => $details
            ], function ($message) use ($user, $status) {
                $message->to($user->email, $user->name)
                    ->subject('تحديث حالة العقد - ' . $this->translateStatus($status));
            });

            // Send SMS notification if phone number exists
            if ($user->phone) {
                $this->sendSMS(
                    $user->phone,
                    'عزيزي ' . $user->name . ', تم تغيير حالة العقد رقم ' .
                        $contractNumber . ' إلى ' . $this->translateStatus($status)
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send notification', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    public function sendPaymentReminderNotification(User $user, $contractNumber, $paymentAmount, $dueDate)
    {
        try {
            // Send email notification
            Mail::send('emails.payment_reminder', [
                'user' => $user,
                'contractNumber' => $contractNumber,
                'paymentAmount' => $paymentAmount,
                'dueDate' => $dueDate
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('تذكير بموعد دفعة الإيجار');
            });

            // Send SMS notification if phone number exists
            if ($user->phone) {
                $this->sendSMS(
                    $user->phone,
                    'عزيزي ' . $user->name . ', لديك دفعة إيجار مستحقة بقيمة ' .
                        $paymentAmount . ' ريال بتاريخ ' . $dueDate . ' للعقد رقم ' . $contractNumber
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send payment reminder', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    public function sendPaymentConfirmationNotification(User $user, $contractNumber, $paymentAmount, $paymentDate)
    {
        try {
            // Send email notification
            Mail::send('emails.payment_confirmation', [
                'user' => $user,
                'contractNumber' => $contractNumber,
                'paymentAmount' => $paymentAmount,
                'paymentDate' => $paymentDate
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('تأكيد دفعة الإيجار');
            });

            // Send SMS notification if phone number exists
            if ($user->phone) {
                $this->sendSMS(
                    $user->phone,
                    'عزيزي ' . $user->name . ', تم استلام دفعة الإيجار بقيمة ' .
                        $paymentAmount . ' ريال بتاريخ ' . $paymentDate . ' للعقد رقم ' . $contractNumber
                );
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send payment confirmation', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    private function sendSMS($phoneNumber, $message)
    {
        // يمكن استخدام خدمة إرسال رسائل SMS سعودية مثل Unifonic أو Twilio
        // هذا مثال تجريبي فقط
        try {
            $apiKey = config('services.sms.api_key');
            $sender = config('services.sms.sender_id');

            $response = Http::post('https://api.sms-provider.com/send', [
                'apiKey' => $apiKey,
                'sender' => $sender,
                'recipient' => $phoneNumber,
                'message' => $message
            ]);

            if (!$response->successful()) {
                Log::warning('SMS API call failed', [
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);
            }

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Exception when sending SMS', [
                'message' => $e->getMessage()
            ]);

            return false;
        }
    }

    private function translateStatus($status)
    {
        $translations = [
            'draft' => 'مسودة',
            'pending' => 'قيد الانتظار',
            'approved' => 'موافق عليه',
            'rejected' => 'مرفوض',
            'active' => 'نشط',
            'terminated' => 'منتهي',
            'expired' => 'منتهي الصلاحية'
        ];

        return $translations[$status] ?? $status;
    }
}
