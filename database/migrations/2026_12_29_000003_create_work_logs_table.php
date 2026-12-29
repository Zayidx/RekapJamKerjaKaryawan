<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->restrictOnDelete();
            $table->foreignId('operator_id')->constrained('operators')->restrictOnDelete();
            $table->string('customer_project');
            $table->date('work_date');
            $table->decimal('work_hours', 5, 2);
            $table->string('report_photo_path');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('edited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['work_date', 'operator_id', 'equipment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_logs');
    }
};
