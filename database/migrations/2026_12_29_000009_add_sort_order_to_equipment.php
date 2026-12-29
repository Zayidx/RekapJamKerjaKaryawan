<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->nullable()->unique()->after('code');
        });

        $sequence = 1;
        foreach (DB::table('equipment')->orderBy('id')->get(['id']) as $equipment) {
            DB::table('equipment')->where('id', $equipment->id)->update(['sort_order' => $sequence]);
            $sequence++;
        }
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropUnique(['sort_order']);
            $table->dropColumn('sort_order');
        });
    }
};
