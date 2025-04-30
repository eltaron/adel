<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('contract_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('payer_id')->constrained('users')->onDelete('cascade'); // القائم بالدفع
            $table->decimal('amount', 10, 2); // المبلغ
            $table->date('due_date'); // تاريخ الاستحقاق
            $table->date('payment_date')->nullable(); // تاريخ الدفع الفعلي
            $table->string('payment_method')->nullable(); // طريقة الدفع
            $table->string('transaction_id')->nullable(); // رقم العملية
            $table->enum('status', ['pending', 'paid', 'overdue', 'cancelled'])->default('pending'); // حالة الدفع
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
