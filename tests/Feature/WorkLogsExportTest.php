<?php

namespace Tests\Feature;

use App\Exports\EquipmentWorkLogSheet;
use App\Exports\WorkLogsExport;
use App\Models\Equipment;
use App\Models\Operator;
use App\Models\User;
use App\Models\WorkLog;
use App\Support\EquipmentCodeSorter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Concerns\Export;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Tests\TestCase;

class WorkLogsExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_creates_one_sheet_per_equipment_with_customer_project(): void
    {
        $firstOperator = $this->createOperator('Operator A');
        $secondOperator = $this->createOperator('Operator B');
        $equipment = Equipment::factory()->create();
        $secondEquipment = Equipment::factory()->create();
        WorkLog::factory()->create([
            'operator_id' => $firstOperator->id,
            'equipment_id' => $secondEquipment->id,
            'created_by' => $firstOperator->user_id,
        ]);
        WorkLog::factory()->create([
            'operator_id' => $secondOperator->id,
            'equipment_id' => $equipment->id,
            'created_by' => $secondOperator->user_id,
        ]);

        $sheets = [...(new WorkLogsExport([]))->sheets()];

        $this->assertCount(2, $sheets);
        $this->assertContainsOnlyInstancesOf(EquipmentWorkLogSheet::class, $sheets);
        $this->assertContains($equipment->code, array_map(fn ($sheet) => $sheet->title(), $sheets));
        $this->assertContains($secondEquipment->code, array_map(fn ($sheet) => $sheet->title(), $sheets));
        $this->assertInstanceOf(Export::class, new WorkLogsExport([]));
        $header = $sheets[0]->array()[3];
        $this->assertSame(['Tanggal', 'Operator', 'Alat', 'Customer Project', 'Jam Kerja', 'Dibuat Oleh', 'Diperbarui Oleh'], $header);
        $this->assertNotContains('Foto Laporan', $header);
        $this->assertNotContains('Customer / Project', $header);
    }

    public function test_admin_can_download_excel_export(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.export'))
            ->assertOk()
            ->assertDownload('rekap-laporan.xlsx');
    }

    public function test_excel_export_applies_blue_fill_only_to_table_header(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        WorkLog::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.export'));
        $response->assertOk();
        $sheet = (new Xlsx)->load($response->baseResponse->getFile()->getPathname())->getActiveSheet();

        $this->assertSame('Tanggal', $sheet->getCell('A4')->getValue());
        $this->assertSame('1F4E78', $sheet->getStyle('A4')->getFill()->getStartColor()->getRGB());
        $this->assertSame('1F4E78', $sheet->getStyle('G4')->getFill()->getStartColor()->getRGB());
        $this->assertSame(Fill::FILL_NONE, $sheet->getStyle('H4')->getFill()->getFillType());
        $this->assertSame(Fill::FILL_NONE, $sheet->getStyle('A5')->getFill()->getFillType());
    }

    public function test_equipment_code_natural_sort_uses_numeric_suffix(): void
    {
        $this->assertLessThan(0, strcmp(EquipmentCodeSorter::key('A-03'), EquipmentCodeSorter::key('A-05')));
        $this->assertLessThan(0, strcmp(EquipmentCodeSorter::key('A-45'), EquipmentCodeSorter::key('A46')));
        $this->assertLessThan(0, strcmp(EquipmentCodeSorter::key('A-21'), EquipmentCodeSorter::key('A31')));
    }

    private function createOperator(string $name): Operator
    {
        $user = User::factory()->create(['name' => $name, 'role' => 'operator']);

        return Operator::create([
            'user_id' => $user->id,
            'name' => $name,
            'nip' => 'NIP-'.$user->id,
            'is_active' => true,
        ]);
    }
}
