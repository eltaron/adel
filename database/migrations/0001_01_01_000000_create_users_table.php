<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('national_id')->unique(); // رقم الهوية السعودية
            $table->date('birthdate')->nullable();
            $table->string('password');
            $table->enum('type', ['individual', 'commercial']); // فرد أو شركة
            $table->string('iban')->nullable(); // رقم الآيبان
            $table->string('commercial_record')->nullable(); // رقم السجل التجاري
            $table->string('commercial_record_file')->nullable(); // ملف السجل التجاري
            $table->string('proxy_file')->nullable(); // ملف الوكالة
            $table->rememberToken();

            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('related_national_id')->nullable()->unique(); // رقم الهوية السعودية
            $table->enum('contract_type', ['tenant', 'lessor'])->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
