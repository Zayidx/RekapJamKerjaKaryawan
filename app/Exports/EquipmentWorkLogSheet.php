<?php

namespace App\Exports;

use App\Models\Equipment;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EquipmentWorkLogSheet implements Export, FromArray, WithColumnWidths, WithEvents, WithStyles, WithTitle
{
    private int $totalRow = 5;

    public function __construct(
        private readonly Equipment $equipment,
        private readonly iterable $logs,
        private readonly ?string $dateFrom,
        private readonly ?string $dateTo,
        private readonly string $sheetTitle,
    ) {}

    public function array(): array
    {
        $period = $this->dateFrom || $this->dateTo
            ? (($this->dateFrom ?: 'awal').' s/d '.($this->dateTo ?: 'akhir'))
            : 'Semua periode';
        $rows = [
            ['REKAP PENGGUNAAN ALAT - '.$this->equipment->code.' - '.$this->equipment->name],
            ['Periode: '.$period],
            [null],
            ['Tanggal', 'Operator', 'Alat', 'Customer Project', 'Jam Kerja', 'Dibuat Oleh', 'Diperbarui Oleh'],
        ];
        $totalHours = 0;

        foreach ($this->logs as $log) {
            $totalHours += (int) $log->work_hours;
            $rows[] = [
                $log->work_date,
                $log->operator->name,
                $log->equipment->name,
                $log->customer_project,
                (int) $log->work_hours,
                $log->creator?->name,
                $log->editor?->name,
            ];
        }

        $this->totalRow = count($rows) + 1;
        $rows[] = ['', 'TOTAL JAM PENGGUNAAN '.$this->equipment->name, '', '', $totalHours, '', ''];

        return $rows;
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function columnWidths(): array
    {
        return ['A' => 14, 'B' => 24, 'C' => 32, 'D' => 30, 'E' => 13, 'F' => 22, 'G' => 22];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => '1F2937']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFFFF']],
            ],
            2 => [
                'font' => ['italic' => true, 'color' => ['rgb' => '4B5563']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
            ],
            'A4:G4' => [
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E78']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ],
            $this->totalRow => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF2CC']],
                'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM]],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $sheet->mergeCells('A1:G1');
                $sheet->mergeCells('A2:G2');
                $sheet->getStyle('A1:G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A2:G2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A5:G'.$this->totalRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $sheet->getStyle('A5:G'.($this->totalRow - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('A5:G'.($this->totalRow - 1))->getBorders()->getAllBorders()->getColor()->setRGB('D1D5DB');
                $sheet->getStyle('E5:E'.$this->totalRow)->getNumberFormat()->setFormatCode('0');
                $sheet->getStyle('A5:A'.$this->totalRow)->getNumberFormat()->setFormatCode('dd-mm-yyyy');
                $sheet->getStyle('A1:G1')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM);
                $sheet->getStyle('A1:G1')->getBorders()->getBottom()->getColor()->setRGB('F59E0B');
                $sheet->freezePane('A5');
            },
        ];
    }
}
