<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\SalesReturn;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;


class SaleReturnExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $user = Auth::user();

        $query = SalesReturn::with('customer');

        if(! $user->hasRole('Super Admin')){
            $query->where('business_id', $user->business_id);
        }

        $saleReturn = $query->get()->map(function($sale){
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

        $total = $saleReturn->sum('Total Amount');
        $paidtotal = $saleReturn->sum('Paid Amount');
        $due_amount = $saleReturn->sum('Due Amount');

        $saleReturn->push([
                'Date'           => '',
                'Reference'      => '',
                'Customer'       => '',
                'Status'         => 'TOTAL',
                'Total Amount'   => $total,
                'Paid Amount'    => $paidtotal,
                'Due Amount'     => $due_amount,
                'Payment Status' => '',
        ]);
        return $saleReturn;
    }

    public function headings():array 
    {
         return[ 'Date',          
                'Reference',     
                'Customer',      
                'Status',        
                'Total Amount',  
                'Paid Amount',   
                'Due Amount',     
                'Payment Status',
            ];
    }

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
