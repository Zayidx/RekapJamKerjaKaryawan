<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('work_logs', 'customer_project_id')) {
            Schema::table('work_logs', function (Blueprint $table) {
                $table->dropForeign(['customer_project_id']);
                $table->dropColumn('customer_project_id');
            });
        }

        Schema::dropIfExists('customer_projects');
    }

    public function down(): void
    {
        Schema::create('customer_projects', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('project_name');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['customer_name', 'project_name']);
        });

        Schema::table('work_logs', function (Blueprint $table) {
            $table->foreignId('customer_project_id')->nullable()->after('operator_id')->constrained()->nullOnDelete();
        });
    }
};
