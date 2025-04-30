<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Document;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use App\Services\EjarService;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ContractController extends Controller
{
    protected $ejarService;
    protected $paymentGatewayService;

    public function __construct(EjarService $ejarService, PaymentGatewayService $paymentGatewayService)
    {
        $this->ejarService = $ejarService;
        $this->paymentGatewayService = $paymentGatewayService;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $contracts = Contract::with(['property', 'property.city', 'property.region', 'lessor', 'tenant'])
            ->where('lessor_id', $user->id)
            ->orWhere('tenant_id', $user->id)
            ->get();

        return response()->json(['contracts' => $contracts]);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contract_method' => 'required',
            'contract_date' => 'nullable',
            'contract_type' => 'required|in:residential,commercial',
            'contract_holder_type' => 'required|in:died,alive',
            'tenant_id' => 'required|exists:users,id',
            'lessor_id' => 'nullable|exists:users,id',
            'contract_number' => 'required|unique:contracts,contract_number|regex:/^[0-9]{12}$/',
            'property_id' => 'required|exists:properties,id',
            'rental_amount' => 'required|numeric|min:0',
            'payment_frequency' => 'required|in:monthly,quarterly,semi_annual,annual',
            'duration' => 'required|integer|min:1',

            'property_type' => 'required|in:apartment,floor,villa,office,shop,warehouse,land,other',
            'city_id' => 'required|exists:cities,id',
            'region_id' => 'required|exists:regions,id',
            'postal_code' => 'required|string|max:20',
            'building_number' => 'required|string|max:20',
            'additional_number' => 'nullable|string|max:20',
            'electricity_meter_number' => 'nullable|string|max:50',
            'water_meter_number' => 'nullable|string|max:50',

            'insurance_amount' => 'nullable',
            'daily_penalty_amount' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $property = Property::findOrFail($request->property_id);

        // التحقق من أن المستخدم هو مالك العقار
        if ($request->lessor_id && $property->owner_id !== $request->lessor_id) {
            return response()->json(['message' => 'You are not authorized to create contracts for this property'], 403);
        }

        try {
            DB::beginTransaction();

            // إنشاء العقد
            $contract = Contract::create([
                'insurance_amount' => $request->insurance_amount,
                'daily_penalty_amount' => $request->daily_penalty_amount,
                'contract_method' => $request->contract_method,
                'contract_date' => $request->contract_date,
                'contract_type' => $request->contract_type,
                'contract_holder_type' => $request->contract_holder_type,
                'lessor_id' => $request->lessor_id,
                'tenant_id' => $request->tenant_id,
                'contract_number' => $request->contract_number,
                'property_id' => $request->property_id,
                'rental_amount' => $request->rental_amount,
                'payment_frequency' => $request->payment_frequency,
                'duration' => $request->duration,

                'property_type' => $request->property_type,
                'city_id' => $request->city_id,
                'region_id' => $request->region_id,
                'postal_code' => $request->postal_code,
                'building_number' => $request->building_number,
                'additional_number' => $request->additional_number,
                'electricity_meter_number' => $request->electricity_meter_number,
                'water_meter_number' => $request->water_meter_number,

                'status' => 'draft'
            ]);

            // إنشاء جدول المدفوعات
            // $this->createPaymentSchedule($contract);

            DB::commit();

            // تحميل العلاقات
            $contract->load(['property', 'city', 'region', 'lessor', 'tenant', 'payments']);

            return response()->json([
                'message' => 'Contract created successfully',
                'contract' => $contract
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error creating contract: ' . $e->getMessage()], 500);
        }
    }

    public function show(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر أو المستأجر للعقد
        if ($contract->lessor_id !== $user->id && $contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $contract->load(['property', 'property.city', 'property.region', 'lessor', 'tenant', 'documents', 'payments']);

        return response()->json(['contract' => $contract]);
    }

    public function update(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر للعقد وأن حالة العقد مسودة
        if ($contract->lessor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($contract->status !== 'draft') {
            return response()->json(['message' => 'Cannot update contract that is not in draft status'], 422);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'sometimes|date|after_or_equal:today',
            'duration' => 'sometimes|integer|min:1',
            'rental_amount' => 'sometimes|numeric|min:0',
            'payment_frequency' => 'sometimes|in:monthly,quarterly,semi_annual,annual',
            'insurance_amount' => 'nullable|numeric|min:0',
            'daily_penalty_amount' => 'nullable|numeric|min:0',
            'additional_terms' => 'nullable|string',
            'documents' => 'nullable|array',
            'documents.*.type' => 'required|string',
            'documents.*.file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $updateData = $request->only([
                'start_date',
                'duration',
                'rental_amount',
                'payment_frequency',
                'insurance_amount',
                'daily_penalty_amount',
                'additional_terms'
            ]);

            // تحديث تاريخ الانتهاء إذا تغير تاريخ البدء أو المدة
            if (isset($updateData['start_date']) || isset($updateData['duration'])) {
                $startDate = isset($updateData['start_date'])
                    ? \Carbon\Carbon::parse($updateData['start_date'])
                    : \Carbon\Carbon::parse($contract->start_date);

                $duration = isset($updateData['duration'])
                    ? $updateData['duration']
                    : $contract->duration;

                $updateData['end_date'] = $startDate->copy()->addMonths($duration)->format('Y-m-d');
            }

            // تحديث العقد
            $contract->update($updateData);

            // إذا تم تغيير المبلغ أو طريقة الدفع، قم بتحديث جدول المدفوعات
            if (
                isset($updateData['rental_amount']) || isset($updateData['payment_frequency']) ||
                isset($updateData['start_date']) || isset($updateData['duration'])
            ) {

                // حذف المدفوعات القديمة ما عدا المدفوعة
                Payment::where('contract_id', $contract->id)
                    ->where('status', '!=', 'paid')
                    ->delete();

                // إعادة إنشاء جدول المدفوعات
                $this->createPaymentSchedule($contract);
            }

            // حفظ مستندات جديدة إذا وجدت
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $index => $documentFile) {
                    $path = $documentFile->store('contract_documents/' . $contract->id, 'public');

                    Document::create([
                        'contract_id' => $contract->id,
                        'type' => $request->input('documents.' . $index . '.type'),
                        'file_path' => $path,
                        'file_name' => $documentFile->getClientOriginalName()
                    ]);
                }
            }

            DB::commit();

            // تحميل العلاقات
            $contract->load(['property', 'property.city', 'property.region', 'lessor', 'tenant', 'documents', 'payments']);

            return response()->json([
                'message' => 'Contract updated successfully',
                'contract' => $contract
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error updating contract: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر للعقد وأن حالة العقد مسودة
        if ($contract->lessor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($contract->status !== 'draft') {
            return response()->json(['message' => 'Cannot delete contract that is not in draft status'], 422);
        }

        try {
            DB::beginTransaction();

            // حذف المستندات المرفقة
            foreach ($contract->documents as $document) {
                Storage::disk('public')->delete($document->file_path);
            }
            $contract->documents()->delete();

            // حذف المدفوعات
            $contract->payments()->delete();

            // حذف العقد
            $contract->delete();

            DB::commit();

            return response()->json(['message' => 'Contract deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error deleting contract: ' . $e->getMessage()], 500);
        }
    }

    public function submitToEjar(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر للعقد وأن حالة العقد مسودة
        if ($contract->lessor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($contract->status !== 'draft') {
            return response()->json(['message' => 'Cannot submit contract that is not in draft status'], 422);
        }

        try {
            // استدعاء خدمة إيجار
            $ejarResponse = $this->ejarService->submitContract($contract);

            if ($ejarResponse['success']) {
                // تحديث رقم التوثيق وحالة العقد
                $contract->update([
                    'ejar_verification_number' => $ejarResponse['verification_number'],
                    'status' => 'pending'
                ]);

                return response()->json([
                    'message' => 'Contract submitted to Ejar successfully',
                    'ejar_verification_number' => $ejarResponse['verification_number']
                ]);
            } else {
                return response()->json([
                    'message' => 'Failed to submit contract to Ejar',
                    'error' => $ejarResponse['error']
                ], 422);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error submitting contract to Ejar: ' . $e->getMessage()], 500);
        }
    }

    public function approve(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المستأجر للعقد وأن حالة العقد معلقة
        if ($contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($contract->status !== 'pending') {
            return response()->json(['message' => 'Cannot approve contract that is not in pending status'], 422);
        }

        try {
            // تحديث حالة العقد
            $contract->update(['status' => 'approved']);

            return response()->json(['message' => 'Contract approved successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error approving contract: ' . $e->getMessage()], 500);
        }
    }

    public function reject(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المستأجر للعقد وأن حالة العقد معلقة
        if ($contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($contract->status !== 'pending') {
            return response()->json(['message' => 'Cannot reject contract that is not in pending status'], 422);
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // تحديث حالة العقد
            $contract->update([
                'status' => 'rejected',
                'additional_terms' => $contract->additional_terms . "\n\nRejection Reason: " . $request->rejection_reason
            ]);

            return response()->json(['message' => 'Contract rejected successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error rejecting contract: ' . $e->getMessage()], 500);
        }
    }

    public function activate(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر للعقد وأن حالة العقد موافق عليها
        if ($contract->lessor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($contract->status !== 'approved') {
            return response()->json(['message' => 'Cannot activate contract that is not in approved status'], 422);
        }

        try {
            // تحديث حالة العقد
            $contract->update(['status' => 'active']);

            return response()->json(['message' => 'Contract activated successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error activating contract: ' . $e->getMessage()], 500);
        }
    }

    public function terminate(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر أو المستأجر للعقد وأن حالة العقد نشطة
        if ($contract->lessor_id !== $user->id && $contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($contract->status !== 'active') {
            return response()->json(['message' => 'Cannot terminate contract that is not in active status'], 422);
        }

        $validator = Validator::make($request->all(), [
            'termination_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // تحديث حالة العقد
            $contract->update([
                'status' => 'terminated',
                'additional_terms' => $contract->additional_terms . "\n\nTermination Reason: " . $request->termination_reason
            ]);

            return response()->json(['message' => 'Contract terminated successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error terminating contract: ' . $e->getMessage()], 500);
        }
    }

    protected function createPaymentSchedule(Contract $contract)
    {
        $startDate = \Carbon\Carbon::parse($contract->start_date);
        $endDate = \Carbon\Carbon::parse($contract->end_date);
        $frequency = $contract->payment_frequency;
        $amount = $contract->rental_amount;

        $payments = [];

        switch ($frequency) {
            case 'monthly':
                $interval = 1;
                $installments = $contract->duration;
                $installmentAmount = $amount / $installments;
                break;
            case 'quarterly':
                $interval = 3;
                $installments = ceil($contract->duration / 3);
                $installmentAmount = $amount / $installments;
                break;
            case 'semi_annual':
                $interval = 6;
                $installments = ceil($contract->duration / 6);
                $installmentAmount = $amount / $installments;
                break;
            case 'annual':
                $interval = 12;
                $installments = ceil($contract->duration / 12);
                $installmentAmount = $amount / $installments;
                break;
        }

        for ($i = 0; $i < $installments; $i++) {
            $dueDate = $i === 0 ? $startDate->copy() : $startDate->copy()->addMonths($interval * $i);

            // إذا كان تاريخ الاستحقاق بعد تاريخ انتهاء العقد، استخدم تاريخ انتهاء العقد
            if ($dueDate > $endDate) {
                $dueDate = $endDate->copy();
            }

            Payment::create([
                'contract_id' => $contract->id,
                'payer_id' => $contract->tenant_id,
                'amount' => $installmentAmount,
                'due_date' => $dueDate->format('Y-m-d'),
                'status' => 'pending'
            ]);
        }
    }
}
