<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertiesTable extends Migration
{
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_id')->constrained('users')->onDelete('cascade'); // المالك
            $table->integer('floors_count')->default(1); // عدد الأدوار
            $table->enum('type', ['apartment', 'floor', 'villa', 'office', 'shop', 'warehouse', 'land', 'other']); // نوع العقار
            $table->enum('usage_type', ['residential', 'commercial', 'families']); // نوع الاستخدام (سكني أو تجاري)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('properties');
    }
}
