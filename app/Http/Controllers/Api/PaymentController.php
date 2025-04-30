<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    protected $paymentGatewayService;

    public function __construct(PaymentGatewayService $paymentGatewayService)
    {
        $this->paymentGatewayService = $paymentGatewayService;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $payments = Payment::with(['contract', 'contract.property', 'payer'])
            ->whereHas('contract', function ($query) use ($user) {
                $query->where('lessor_id', $user->id)
                    ->orWhere('tenant_id', $user->id);
            })
            ->orderBy('due_date')
            ->get();

        return response()->json(['payments' => $payments]);
    }

    public function show(Request $request, Payment $payment)
    {
        $user = $request->user();
        $payment->load(['contract', 'contract.property', 'payer']);

        // التحقق من أن المستخدم هو المؤجر أو المستأجر للعقد المرتبط بالدفعة
        if ($payment->contract->lessor_id !== $user->id && $payment->contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['payment' => $payment]);
    }

    public function initiatePayment(Request $request, Payment $payment)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المستأجر للعقد المرتبط بالدفعة
        if ($payment->contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // التحقق من أن حالة الدفعة معلقة
        if ($payment->status !== 'pending') {
            return response()->json(['message' => 'Payment is not in pending status'], 422);
        }

        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|string|in:credit_card,mada,stcpay,applepay',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // استدعاء خدمة بوابة الدفع
            $paymentResponse = $this->paymentGatewayService->initiatePayment([
                'amount' => $payment->amount,
                'payment_method' => $request->payment_method,
                'customer_id' => $user->id,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'reference_id' => 'PAY-' . $payment->id,
                'description' => 'Rent payment for contract #' . $payment->contract->contract_number
            ]);

            if ($paymentResponse['success']) {
                return response()->json([
                    'message' => 'Payment initiated successfully',
                    'payment_url' => $paymentResponse['payment_url'],
                    'payment_id' => $paymentResponse['payment_id']
                ]);
            } else {
                return response()->json([
                    'message' => 'Failed to initiate payment',
                    'error' => $paymentResponse['error']
                ], 422);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error initiating payment: ' . $e->getMessage()], 500);
        }
    }

    public function confirmPayment(Request $request, Payment $payment)
    {
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // تحديث تفاصيل الدفع
            $payment->update([
                'payment_date' => now(),
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id,
                'status' => 'paid'
            ]);

            return response()->json([
                'message' => 'Payment confirmed successfully',
                'payment' => $payment
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error confirming payment: ' . $e->getMessage()], 500);
        }
    }

    public function getPaymentsByContract(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر أو المستأجر للعقد
        if ($contract->lessor_id !== $user->id && $contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $payments = Payment::where('contract_id', $contract->id)
            ->orderBy('due_date')
            ->get();

        return response()->json(['payments' => $payments]);
    }
}
