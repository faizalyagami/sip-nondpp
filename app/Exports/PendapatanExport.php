<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping};

class PendapatanExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $rows, private string $labelKey, private array $extraHeadings = []) {}
    public function collection()
    {
        return $this->rows;
    }
    public function headings(): array
    {
        return array_merge([ucfirst(str_replace('_', ' ', $this->labelKey))], $this->extraHeadings, ['Jumlah Transaksi', 'Total Pendapatan']);
    }
    public function map($r): array
    {
        $base = [$r->{$this->labelKey} ?? '-'];
        foreach ($this->extraHeadings as $h) {
            $k = strtolower(str_replace(' ', '_', $h));
            $base[] = $r->$k ?? '-';
        }
        return array_merge($base, [$r->transaksi ?? 0, $r->total ?? 0]);
    }
}
