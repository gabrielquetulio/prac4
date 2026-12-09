<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InspectionsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private Collection $inspections) {}

    public function collection(): Collection
    {
        return $this->inspections;
    }

    public function headings(): array
    {
        return ['Mural Code', 'Mural Name', 'Site Type', 'Inspection Date', 'Condition', 'Affected Area (%)', 'Follow-up Priority'];
    }

    public function map($i): array
    {
        return [
            $i->mural_code, $i->mural_name, $i->site_type,
            $i->inspection_date->format('Y-m-d'), $i->condition,
            $i->affected_area_percent, $i->follow_up_priority,
        ];
    }
}