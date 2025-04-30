<?php
// app/Services/PaymentGatewayService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentGatewayService
{
    protected $apiUrl;
    protected $merchantId;
    protected $secretKey;
    protected $callbackUrl;

    public function __construct()
    {
        // تكوين بوابة الدفع استناداً إلى ملف الكونفيغ
        $this->apiUrl = config('services.payment.api_url');
        $this->merchantId = config('services.payment.merchant_id');
        $this->secretKey = config('services.payment.secret_key');
        $this->callbackUrl = config('services.payment.callback_url');
    }

    public function initiatePayment(array $paymentData)
    {
        try {
            // بناء طلب الدفع
            $requestData = [
                'merchant_id' => $this->merchantId,
                'amount' => $paymentData['amount'],
                'currency' => 'SAR',
                'payment_method' => $paymentData['payment_method'],
                'customer_id' => $paymentData['customer_id'],
                'customer_name' => $paymentData['customer_name'],
                'customer_email' => $paymentData['customer_email'],
                'reference_id' => $paymentData['reference_id'],
                'description' => $paymentData['description'],
                'callback_url' => $this->callbackUrl,
            ];

            // إضافة توقيع لتأمين الطلب
            $requestData['signature'] = $this->generateSignature($requestData);

            // إرسال طلب إنشاء عملية دفع جديدة
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . '/checkout/create', $requestData);

            if ($response->successful()) {
                $responseData = $response->json();
                Log::info('Payment initiated successfully', $responseData);

                return [
                    'success' => true,
                    'payment_url' => $responseData['payment_url'],
                    'payment_id' => $responseData['payment_id']
                ];
            } else {
                Log::error('Failed to initiate payment', [
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);

                return [
                    'success' => false,
                    'error' => 'Failed to initiate payment: ' . ($response->json()['message'] ?? 'Unknown error')
                ];
            }
        } catch (\Exception $e) {
            Log::error('Exception when initiating payment', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Exception occurred: ' . $e->getMessage()
            ];
        }
    }

    public function verifyPayment($paymentId)
    {
        try {
            $requestData = [
                'merchant_id' => $this->merchantId,
                'payment_id' => $paymentId
            ];

            $requestData['signature'] = $this->generateSignature($requestData);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . '/checkout/verify', $requestData);

            if ($response->successful()) {
                $responseData = $response->json();

                return [
                    'success' => true,
                    'status' => $responseData['status'],
                    'transaction_id' => $responseData['transaction_id'] ?? null,
                    'payment_method' => $responseData['payment_method'] ?? null,
                    'data' => $responseData
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Failed to verify payment: ' . ($response->json()['message'] ?? 'Unknown error')
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Exception occurred: ' . $e->getMessage()
            ];
        }
    }

    public function refundPayment($transactionId, $amount, $reason)
    {
        try {
            $requestData = [
                'merchant_id' => $this->merchantId,
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'reason' => $reason
            ];

            $requestData['signature'] = $this->generateSignature($requestData);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . '/refunds/create', $requestData);

            if ($response->successful()) {
                $responseData = $response->json();

                return [
                    'success' => true,
                    'refund_id' => $responseData['refund_id'],
                    'status' => $responseData['status'],
                    'data' => $responseData
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Failed to refund payment: ' . ($response->json()['message'] ?? 'Unknown error')
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Exception occurred: ' . $e->getMessage()
            ];
        }
    }

    private function generateSignature($data)
    {
        // ترتيب البيانات بشكل أبجدي
        ksort($data);

        // تحويل البيانات إلى سلسلة نصية
        $dataString = '';
        foreach ($data as $key => $value) {
            $dataString .= $key . '=' . $value . '&';
        }

        // إزالة آخر علامة &
        $dataString = rtrim($dataString, '&');

        // إنشاء التوقيع باستخدام المفتاح السري
        return hash_hmac('sha256', $dataString, $this->secretKey);
    }
}
