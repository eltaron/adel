<?php
// app/Http/Controllers/API/WebhookController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected $paymentGatewayService;

    public function __construct(PaymentGatewayService $paymentGatewayService)
    {
        $this->paymentGatewayService = $paymentGatewayService;
    }

    public function handlePaymentCallback(Request $request)
    {
        Log::info('Payment callback received', $request->all());

        try {
            // التحقق من صحة البيانات المستلمة
            $paymentId = $request->payment_id;

            if (!$paymentId) {
                return response()->json(['message' => 'Invalid request: missing payment_id'], 400);
            }

            // التحقق من حالة الدفع من بوابة الدفع
            $verificationResult = $this->paymentGatewayService->verifyPayment($paymentId);

            if (!$verificationResult['success']) {
                Log::error('Payment verification failed', $verificationResult);
                return response()->json(['message' => 'Payment verification failed'], 400);
            }

            // العثور على الدفعة استناداً إلى reference_id المخزن في معلومات الدفع
            $referenceId = $verificationResult['data']['reference_id'] ?? '';
            $paymentRef = explode('-', $referenceId);

            if (count($paymentRef) < 2 || $paymentRef[0] !== 'PAY') {
                return response()->json(['message' => 'Invalid reference format'], 400);
            }

            $paymentId = $paymentRef[1];
            $payment = Payment::find($paymentId);

            if (!$payment) {
                Log::error('Payment not found', ['reference_id' => $referenceId]);
                return response()->json(['message' => 'Payment not found'], 404);
            }

            // تحديث حالة الدفع بناءً على استجابة بوابة الدفع
            if ($verificationResult['status'] === 'paid' || $verificationResult['status'] === 'completed') {
                $payment->update([
                    'payment_date' => now(),
                    'payment_method' => $verificationResult['payment_method'],
                    'transaction_id' => $verificationResult['transaction_id'],
                    'status' => 'paid'
                ]);

                Log::info('Payment marked as paid', ['payment_id' => $payment->id]);
            } else if ($verificationResult['status'] === 'failed') {
                $payment->update([
                    'status' => 'failed',
                    'payment_notes' => $verificationResult['data']['failure_reason'] ?? 'Payment failed'
                ]);

                Log::info('Payment marked as failed', ['payment_id' => $payment->id]);
            }

            return response()->json(['message' => 'Webhook processed successfully']);
        } catch (\Exception $e) {
            Log::error('Error processing payment webhook', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['message' => 'Error processing webhook: ' . $e->getMessage()], 500);
        }
    }

    public function handleEjarCallback(Request $request)
    {
        Log::info('Ejar callback received', $request->all());

        try {
            // التحقق من صحة البيانات المستلمة
            $verificationNumber = $request->verification_number;
            $status = $request->status;

            if (!$verificationNumber || !$status) {
                return response()->json(['message' => 'Invalid request: missing required parameters'], 400);
            }

            // العثور على العقد استناداً إلى رقم التوثيق
            $contract = \App\Models\Contract::where('ejar_verification_number', $verificationNumber)->first();

            if (!$contract) {
                Log::error('Contract not found', ['verification_number' => $verificationNumber]);
                return response()->json(['message' => 'Contract not found'], 404);
            }

            // تحديث حالة العقد بناءً على استجابة إيجار
            switch ($status) {
                case 'approved':
                    $contract->update(['status' => 'approved']);
                    break;
                case 'rejected':
                    $contract->update([
                        'status' => 'rejected',
                        'additional_terms' => $contract->additional_terms . "\n\nRejection Reason: " . ($request->rejection_reason ?? 'Not provided')
                    ]);
                    break;
                case 'terminated':
                    $contract->update([
                        'status' => 'terminated',
                        'additional_terms' => $contract->additional_terms . "\n\nTermination Reason: " . ($request->termination_reason ?? 'Not provided')
                    ]);
                    break;
                case 'active':
                    $contract->update(['status' => 'active']);
                    break;
            }

            Log::info('Contract status updated', [
                'contract_id' => $contract->id,
                'new_status' => $status
            ]);

            return response()->json(['message' => 'Webhook processed successfully']);
        } catch (\Exception $e) {
            Log::error('Error processing Ejar webhook', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['message' => 'Error processing webhook: ' . $e->getMessage()], 500);
        }
    }
}
