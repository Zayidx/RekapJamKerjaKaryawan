<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('work_logs')->select(['id', 'work_hours'])->cursor() as $log) {
            DB::table('work_logs')->where('id', $log->id)->update([
                'work_hours' => (int) floor((float) $log->work_hours),
            ]);
        }

        Schema::table('work_logs', function (Blueprint $table) {
            $table->unsignedTinyInteger('work_hours')->change();
        });
    }

    public function down(): void
    {
        Schema::table('work_logs', function (Blueprint $table) {
            $table->decimal('work_hours', 5, 2)->change();
        });
    }
};
