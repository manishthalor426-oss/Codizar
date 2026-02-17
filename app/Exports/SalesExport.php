<?php

namespace App\Exports;

use App\Models\Sales;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class SalesExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * Data
     */
    public function collection()
    {
        $user = Auth::user();

        $query = Sales::with('customer');

        // Super Admin = sab data
        if (! $user->hasRole('Super Admin')) {
            $query->where('business_id', $user->business_id);
        }

        $sales = $query->get()->map(function ($sale) {
            return [
                'Date'           => optional($sale->date)->format('d-m-Y'),
                'Reference'      => $sale->reference,
                'Customer'       => $sale->customer?->name,
                'Status'         => $sale->status,
                'Total Amount'   => $sale->grand_total,
                'Paid Amount'    => $sale->paid_amount,
                'Due Amount'     => $sale->due_amount,
                'Payment Status' => $sale->payment_status,
            ];
        });

        // 🔹 Totals calculate
        $totalSales = $sales->sum('Total Amount');
        $totalPaid  = $sales->sum('Paid Amount');
        $totalDue   = $sales->sum('Due Amount');

        // 🔹 Add totals row at the end
        $sales->push([
            'Date'           => '',
            'Reference'      => '',
            'Customer'       => '',
            'Status'         => 'TOTAL',
            'Total Amount'   => $totalSales,
            'Paid Amount'    => $totalPaid,
            'Due Amount'     => $totalDue,
            'Payment Status' => '',
        ]);

        return $sales;
    }

    /**
     * Headings
     */
    public function headings(): array
    {
        return [
            'Date',
            'Reference',
            'Customer',
            'Status',
            'Total Amount',
            'Paid Amount',
            'Due Amount',
            'Payment Status',
        ];
    }

    /**
     * Styling
     */
    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        // 🔹 Heading row style
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E5E7EB'], // light gray
            ],
        ]);

        // 🔹 Full table borders
        $sheet->getStyle("A1:H{$highestRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // 🔹 Amount columns right align
        $sheet->getStyle("E2:G{$highestRow}")
            ->getAlignment()
            ->setHorizontal('right');

            // 🔹 Center align Date, Reference, Customer, Status
$sheet->getStyle("A2:D{$highestRow}")
    ->getAlignment()
    ->setHorizontal('center');


        // 🔹 Totals row style
        $sheet->getStyle("A{$highestRow}:H{$highestRow}")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFF3C4'], // light yellow
            ],
        ]);

        return [];
    }
}
