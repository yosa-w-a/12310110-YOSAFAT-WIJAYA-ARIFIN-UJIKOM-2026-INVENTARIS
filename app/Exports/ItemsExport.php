<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ItemsExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents
{
    public function collection()
    {
        return Item::with('category')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Category', 'Name', 'Total', 'Repair', 'Tgl Dibuat'
        ];
    }

    public function map($item): array
    {
        // Fitur auto-numbering (manual increment)
        static $no = 0;
        $no++;

        return [
            $no,
            $item->category->name ?? 'Tanpa Kategori',
            $item->name,
            $item->total,
            // Jika repair 0, tampilkan "-", jika tidak tampilkan angkanya
            $item->repair == 0 ? '-' : $item->repair,
            // Format tanggal: nama bulan tanggal, tahun (contoh: October 15, 2026)
            $item->created_at->format('F d, Y'),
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

                $event->sheet->mergeCells('A1:F1');
                $event->sheet->setCellValue('A1', 'Daftar Items');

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
                        'startColor' => ['rgb' => '4472C4'],
                    ],
                ]);
            },
        ];
    }
}
