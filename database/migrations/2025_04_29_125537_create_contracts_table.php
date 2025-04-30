<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractsTable extends Migration
{
    public function up()
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('contract_method');
            $table->enum('contract_type', ['residential', 'commercial']); // نوع العقد (سكني أو تجاري)
            $table->enum('contract_holder_type', ['died', 'alive'])->nullable();
            $table->foreignUuid('lessor_id')->constrained('users')->onDelete('cascade'); // المؤجر
            $table->foreignUuid('tenant_id')->constrained('users')->onDelete('cascade'); // المستأجر
            $table->string('contract_number')->unique(); // رقم العقد
            $table->foreignUuid('property_id')->constrained()->onDelete('cascade'); // العقار
            $table->decimal('rental_amount', 10, 2); // قيمة الإيجار
            $table->enum('payment_frequency', ['monthly', 'quarterly', 'semi_annual', 'annual']); // طريقة الدفع
            $table->integer('duration')->comment('Duration in months'); // مدة العقد بالشهور
            $table->enum('property_type', ['apartment', 'floor', 'villa', 'office', 'shop', 'warehouse', 'land', 'other']);
            $table->foreignUuid('city_id')->constrained()->onDelete('cascade'); // المدينة
            $table->foreignUuid('region_id')->constrained()->onDelete('cascade'); // المنطقة
            $table->string('postal_code'); // الرمز البريدي
            $table->string('building_number'); // رقم المبنى
            $table->string('additional_number')->nullable(); // الرقم الإضافي
            $table->string('electricity_meter_number')->nullable(); // رقم عداد الكهرباء
            $table->string('water_meter_number')->nullable(); // رقم عداد الماء
            $table->string('ejar_verification_number')->nullable(); // رقم التوثيق في منصة إيجار
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'active', 'expired', 'terminated'])
                ->default('draft'); // حالة العقد
            $table->date('contract_date');
            $table->decimal('insurance_amount', 10, 2)->nullable(); // مبلغ التأمين
            $table->decimal('daily_penalty_amount', 10, 2)->nullable(); // مبلغ الغرامة اليومي
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contracts');
    }
}
