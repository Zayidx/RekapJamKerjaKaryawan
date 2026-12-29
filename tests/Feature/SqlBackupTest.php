<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SqlBackup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SqlBackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_sqlite_backup_contains_schema_and_data(): void
    {
        DB::statement('CREATE TABLE backup_test (id INTEGER PRIMARY KEY, name TEXT NOT NULL)');
        DB::table('backup_test')->insert(['id' => 1, 'name' => "O'Brien"]);

        $dump = (new SqlBackup)->dump();

        $this->assertStringContainsString('CREATE TABLE backup_test', $dump);
        $this->assertStringContainsString("INSERT INTO \"backup_test\" (\"id\", \"name\") VALUES (1, 'O''Brien');", $dump);
    }

    public function test_admin_can_download_sql_backup(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.backup'))
            ->assertOk()
            ->assertHeader('content-type', 'application/sql; charset=UTF-8');
    }
}
