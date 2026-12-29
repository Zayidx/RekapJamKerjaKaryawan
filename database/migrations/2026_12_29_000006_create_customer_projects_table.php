<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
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
            $table->foreignId('customer_project_id')->nullable()->after('operator_id')->constrained()->restrictOnDelete();
        });

        $existing = DB::table('work_logs')->whereNotNull('customer_project')->distinct()->pluck('customer_project');
        foreach ($existing as $name) {
            $id = DB::table('customer_projects')->insertGetId([
                'customer_name' => $name,
                'project_name' => '-',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('work_logs')->where('customer_project', $name)->update(['customer_project_id' => $id]);
        }

        Schema::table('work_logs', function (Blueprint $table) {
            $table->dropColumn('customer_project');
        });

        Schema::table('work_logs', function (Blueprint $table) {
            $table->foreignId('customer_project_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('work_logs', function (Blueprint $table) {
            $table->string('customer_project')->nullable()->after('operator_id');
        });

        DB::table('work_logs')
            ->join('customer_projects', 'customer_projects.id', '=', 'work_logs.customer_project_id')
            ->update([
                'work_logs.customer_project' => DB::raw("CONCAT(customer_projects.customer_name, ' / ', customer_projects.project_name)"),
            ]);

        Schema::table('work_logs', function (Blueprint $table) {
            $table->dropForeign(['customer_project_id']);
            $table->dropColumn('customer_project_id');
        });
        Schema::dropIfExists('customer_projects');
    }
};
