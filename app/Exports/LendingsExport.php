<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LendingsExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents
{
    public function collection()
    {
        return Lending::with(['items', 'editor'])->latest()->get();
    }

    public function headings(): array
    {
        return ['Nama Peminjam', 'Barang & Jumlah', 'Keterangan', 'Tgl Pinjam', 'Tgl Kembali', 'Dicatat Oleh'];
    }

    public function map($lending): array
    {
        // Menggabungkan nama barang dan jumlahnya menjadi satu teks
        $barangPinjaman = $lending->items->map(function ($item) {
            return $item->name . ' (' . $item->pivot->total_borrowed . ')';
        })->implode(', ');

        return [
            $lending->name,
            $barangPinjaman,
            $lending->ket ?? '-',
            \Carbon\Carbon::parse($lending->loan_date)->format('F d, Y'),
            $lending->return_date ? \Carbon\Carbon::parse($lending->return_date)->format('F d, Y') : 'Belum Dikembalikan',
            $lending->editor->name ?? 'Sistem',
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
                $event->sheet->setCellValue('A1', 'Daftar Peminjaman');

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
