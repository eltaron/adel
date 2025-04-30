<?php
// app/Services/EjarService.php
namespace App\Services;

use App\Models\Contract;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EjarService
{
    protected $apiUrl;
    protected $apiKey;
    protected $apiSecret;

    public function __construct()
    {
        $this->apiUrl = config('services.ejar.api_url');
        $this->apiKey = config('services.ejar.api_key');
        $this->apiSecret = config('services.ejar.api_secret');
    }

    public function submitContract(Contract $contract)
    {
        try {
            $contract->load(['property', 'property.city', 'property.region', 'lessor', 'tenant']);

            // بناء هيكل البيانات المطلوب لمنصة إيجار
            $contractData = [
                'request_id' => uniqid('ejar_'),
                'contract_details' => [
                    'contract_type' => $contract->contract_type, // residential or commercial
                    'start_date' => $contract->start_date,
                    'end_date' => $contract->end_date,
                    'duration' => $contract->duration, // duration in months
                    'rental_amount' => $contract->rental_amount,
                    'payment_frequency' => $this->mapPaymentFrequency($contract->payment_frequency),
                    'insurance_amount' => $contract->insurance_amount ?? 0,
                    'daily_penalty_amount' => $contract->daily_penalty_amount ?? 0,
                    'additional_terms' => $contract->additional_terms ?? '',
                ],
                'property_details' => [
                    'property_type' => $contract->property->type,
                    'usage_type' => $contract->property->usage_type,
                    'is_families_only' => $contract->property->is_families_only,
                    'floors_count' => $contract->property->floors_count,
                    'electricity_meter_number' => $contract->property->electricity_meter_number,
                    'water_meter_number' => $contract->property->water_meter_number,
                    'region' => $contract->property->region->name,
                    'city' => $contract->property->city->name,
                    'postal_code' => $contract->property->postal_code,
                    'building_number' => $contract->property->building_number,
                    'additional_number' => $contract->property->additional_number,
                    'address' => $contract->property->address,
                    'area' => $contract->property->area,
                    'deed_number' => $contract->property->deed_number,
                ],
                'lessor_details' => [
                    'name' => $contract->lessor->name,
                    'national_id' => $contract->lessor->national_id,
                    'phone' => $contract->lessor->phone,
                    'email' => $contract->lessor->email,
                    'type' => $contract->lessor->type,
                    'commercial_record' => $contract->lessor->commercial_record,
                    'iban' => $contract->lessor->iban,
                ],
                'tenant_details' => [
                    'name' => $contract->tenant->name,
                    'national_id' => $contract->tenant->national_id,
                    'phone' => $contract->tenant->phone,
                    'email' => $contract->tenant->email,
                    'type' => $contract->tenant->type,
                    'commercial_record' => $contract->tenant->commercial_record,
                    'iban' => $contract->tenant->iban,
                ]
            ];

            // إرسال الطلب إلى منصة إيجار
            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey,
                'X-API-SECRET' => $this->apiSecret,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . '/contracts', $contractData);

            if ($response->successful()) {
                $responseData = $response->json();
                Log::info('Contract submitted to Ejar successfully', $responseData);

                return [
                    'success' => true,
                    'verification_number' => $responseData['verification_number'],
                    'data' => $responseData
                ];
            } else {
                Log::error('Failed to submit contract to Ejar', [
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);

                return [
                    'success' => false,
                    'error' => 'Failed to submit contract: ' . ($response->json()['message'] ?? 'Unknown error')
                ];
            }
        } catch (\Exception $e) {
            Log::error('Exception when submitting contract to Ejar', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Exception occurred: ' . $e->getMessage()
            ];
        }
    }

    public function verifyContract($verificationNumber)
    {
        try {
            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey,
                'X-API-SECRET' => $this->apiSecret,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->get($this->apiUrl . '/contracts/verify/' . $verificationNumber);

            if ($response->successful()) {
                $responseData = $response->json();
                return [
                    'success' => true,
                    'status' => $responseData['status'],
                    'data' => $responseData
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Failed to verify contract: ' . ($response->json()['message'] ?? 'Unknown error')
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Exception occurred: ' . $e->getMessage()
            ];
        }
    }

    public function terminateContract(Contract $contract, $reason)
    {
        try {
            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey,
                'X-API-SECRET' => $this->apiSecret,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . '/contracts/terminate', [
                'verification_number' => $contract->ejar_verification_number,
                'termination_reason' => $reason,
                'termination_date' => now()->format('Y-m-d')
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                return [
                    'success' => true,
                    'data' => $responseData
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Failed to terminate contract: ' . ($response->json()['message'] ?? 'Unknown error')
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Exception occurred: ' . $e->getMessage()
            ];
        }
    }

    private function mapPaymentFrequency($frequency)
    {
        // تحويل تنسيق طريقة الدفع إلى التنسيق المطلوب لمنصة إيجار
        $mapping = [
            'monthly' => 'monthly',
            'quarterly' => 'quarterly',
            'semi_annual' => 'biannual',
            'annual' => 'annual'
        ];

        return $mapping[$frequency] ?? 'monthly';
    }
}
