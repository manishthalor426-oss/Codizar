<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\PurchaseReturn;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PurchaseReturnExport implements FromCollection,WithHeadings, WithStyles, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
      public function collection()
    {
     
     $user = Auth::user();
     $query = PurchaseReturn::with('supplier');

     if(!$user->hasRole('Super Admin')){
        $query->where('business_id', $user->business_id);
     }
      
      $purchase = $query->get()->map(function($purchase){
         return[
            'Date'           => optional($purchase->date)->format('d-m-Y'),
            'Reference'      => $purchase->reference,
            'Supplier'       => $purchase->supplier?->name,
            'Status'         => $purchase->status,
            'Total Amount'   => $purchase->grand_total,
            'Paid Amount'    => $purchase->paid_amount,
            'Due Amount'     => $purchase->due_amount,
            'Payment Status' => $purchase->payment_status,

         ];
      });

       $total = $purchase->sum('Total Amount');
   $totalPaid = $purchase->sum('Paid Amount');
   $totaldue = $purchase->sum('Due Amount');


    $purchase->push([
        'Date' => '',
        'Reference' => '',
        'Supplier' => '',
        'Status' => 'Total',
        'Total Amount' => $total,
        'Paid Amount' => $totalPaid,
        'Due Amount' => $totaldue,
        'Payment Status' => '',
    ]);
   return $purchase;
    }
   
  


       public function headings():array 
    {
         return[ 
                'Date',          
                'Reference',     
                'Supplier',      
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
