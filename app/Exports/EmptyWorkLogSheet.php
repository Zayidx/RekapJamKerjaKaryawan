<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class EmptyWorkLogSheet implements Export, FromArray, WithTitle
{
    public function array(): array
    {
        return [['Tidak ada laporan untuk filter periode ini.']];
    }

    public function title(): string
    {
        return 'Tidak Ada Data';
    }
}
