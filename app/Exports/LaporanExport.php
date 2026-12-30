<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping, WithStyles};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        private Collection $rows,
        private array $headings,
        private \Closure $mapRow
    ) {}

    public function collection()
    {
        return $this->rows;
    }
    public function headings(): array
    {
        return $this->headings;
    }
    public function map($row): array
    {
        return ($this->mapRow)($row);
    }
}
