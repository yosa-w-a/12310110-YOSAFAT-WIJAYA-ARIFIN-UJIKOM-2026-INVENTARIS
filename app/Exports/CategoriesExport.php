<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class CategoriesExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents
{
    public function collection()
    {
        return Category::withCount('items')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Name', 'Division PJ', 'Total Items', 'Tgl Dibuat'
        ];
    }

    public function map($category): array
    {
        // Fitur auto-numbering (manual increment)
        static $no = 0;
        $no++;

        return [
            $no,
            $category->name,
            $category->division_pj,
            $category->items_count,
            $category->created_at->format('F d, Y'),
        ];
    }

    public function startCell(): string
    {
        return 'A2';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->insertNewRowBefore(1, 1);

                $event->sheet->mergeCells('A1:E1');
                $event->sheet->setCellValue('A1', 'Daftar Categories');

                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4472C4'], // Blue
                    ],
                ]);
            },
        ];
    }
}

