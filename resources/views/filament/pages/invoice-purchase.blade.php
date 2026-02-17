<x-filament::page>

<style>
    /* Force Side-by-Side Layout */
    .force-grid {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr) !important; /* 3 बराबर कॉलम */
        gap: 20px !important;
        width: 100% !important;
        align-items: start !important;
    }

    /* Print Styles to keep it horizontal on paper */
    @media print {
        .fi-sidebar, .fi-topbar, .fi-header, .fi-breadcrumbs, .fi-footer, .no-print { 
            display: none !important; 
        }
        .force-grid {
            display: grid !important;
            grid-template-columns: 33% 33% 33% !important;
        }
    }

    /* Table & UI Styling */
    .invoice-table thead th {
        background-color: #4b5563 !important;
        color: #ffffff !important;
        font-weight: 600;
        text-align: center;
        padding: 12px 10px;
        border-right: 1px solid rgba(255, 255, 255, 0.2) !important;
    }
    .invoice-table thead th:first-child { text-align: left; }
    .invoice-table thead th:last-child { border-right: none !important; text-align: right; }

    .product-badge {
        background-color: #10b981;
        color: white;
        font-size: 10px;
        font-weight: 800;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
    }

    .info-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e3a8a;
        border-bottom: 2px solid #f3f4f6;
        padding-bottom: 5px;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .total-container {
        width: 320px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 12px;
        border-bottom: 1px solid #f3f4f6;
    }
    .symbol-box { font-weight: bold; color: #6b7280; margin-right: 5px;}
    .m{
        margin-left:20px;
    }
    .ma{
        margin-left:35px;
    }
    .me{
        margin-left:25px;

    }
    .mf{
        margin-left:12px;

    }
    .summary-wrapper {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 20px;
}

.summary-card {
    background: #1e293b;
    color: white;
    padding: 15px 20px;
    border-radius: 12px;
    width: 250px;
}
 .summary-card {
        background: #1e293b !important;
        color: white !important;
        border: 1px solid #cbd5e1 !important;
    }
</style>
@php

$currency = match(auth()->user()?->business?->currency){
    'INR' => '₹',
    'USD' => '$',
    default => '₹'
};

@endphp
<x-filament::button wire:click="sendInvoiceEmail" icon="heroicon-m-envelope" style="margin-right: 12%;">
           Send Email
        </x-filament::button>
<div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
    
    {{-- Header Section --}}
    <div class="flex justify-between items-center p-4 border-b bg-gray-50/50">
        <div class="text-sm font-bold">
            <span class="text-gray-500">Reference:</span> {{ $record->reference }}
        </div>
        <button onclick="window.print()" class="no-print px-4 py-1.5 text-xs font-bold border rounded bg-white">
            Print
        </button>
    </div>

    <div class="p-6">
        {{-- FIXED: One-Line Info Grid (forced with CSS) --}}
        <div class="force-grid mb-10">
            
            {{-- Column 1: Company --}}
            <div>
                <h3 class="info-title">Company Info:</h3>
                <div class="text-sm">
                    <p class="font-black text-gray-900">{{ $record->business->name }}</p>
                    <p class="text-gray-600">{{ $record->business->address }}</p>
                    <p class="text-gray-600">Email: {{ $record->business->email }}</p>
                    <p class="text-gray-600">Phone: {{ $record->business->phone }}</p>
                </div>
            </div>

            {{-- Column 2: Supplier --}}
            <div class="border-l border-gray-100 pl-6">
                <h3 class="info-title">Supplier Info:</h3>
                <div class="text-sm">
                    <p class="font-black text-gray-900">{{ $record->supplier->name }}</p>
                    <p class="text-gray-600">{{ $record->supplier->address ?? 'N/A' }}</p>
                    <p class="text-gray-600">Email: {{ $record->supplier->email }}</p>
                    <p class="text-gray-600">Phone: {{ $record->supplier->phone }}</p>
                </div>
            </div>

            {{-- Column 3: Invoice --}}
            <div class="border-l border-gray-100 pl-6">
                <h3 class="info-title">Invoice Info:</h3>
                <div class="text-sm space-y-1">
                    <div><span>Invoice:</span> <span class="font-bold m">INV/{{ $record->reference }}</span></div>
                    <div><span>Date:</span> <span class="text-gray-600 ma">{{ $record->purchase_date->format('d M, Y') }}</span></div>
                    <div><span>Status:</span> <span class="font-bold text-green-600 me">{{ $record->status }}</span></div>
                    <div><span>Payment:</span> <span class="font-bold mf">{{ $record->payment_status }}</span></div>
                </div>
            </div>

        </div>
<br>

        <hr><br>

        {{-- Table Section --}}
        <div class="mb-8 border border-gray-200 rounded overflow-hidden">
            <table class="w-full invoice-table text-sm">
                <thead>
                    <tr>
                        <th style="text-align: left;">Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Discount</th>
                        <th>Tax</th>
                        <th style="border:none; text-align: right;">Sub Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($record->purchaseitems as $item)
                    <tr>
                        <td class="p-3">
                            <div class="font-bold">{{ $item->product->product_name }}</div>
                            <span class="product-badge">{{ $item->product->code }}</span>
                        </td>
                        <td class="text-center p-3 font-medium">{{ $currency }}{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-center p-3 font-bold">{{ $item->quantity }}</td>
                        <td class="text-center p-3 text-gray-500">{{ $currency }}{{ number_format($item->discount, 2) }}</td>
                        <td class="text-center p-3 text-gray-500">{{ $currency }}{{ number_format($item->tax, 2) }}</td>
                        <td class="text-right p-3 font-black bg-gray-50/30">{{ $currency }}{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
<br>

 @php
        $subtotal = $record->purchaseitems->sum(fn($item) => 
            $item->unit_price * $item->quantity
    );
        $discount = $record->discount ?? 0;
        $tax      = $record->tax ?? 0;


        $discountamount =  ($subtotal * $discount) / 100;
        $tdiscount = $subtotal - $discountamount;
        $taxamount = ($tdiscount * $tax) / 100;
        $shipping = $record->shipping ?? 0;
        
        $grandtotal = $tdiscount + $taxamount + $shipping;

        
        @endphp

        <div class="summary-wrapper">
            <div class="summary-card">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; opacity: 0.8;">
                    <span>Tax ({{ (int)$tax }}%)</span>
                    <span>(+) {{ $currency }}{{ number_format($taxamount, 2) }}</span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; opacity: 0.8;">
                    <span>Discount ({{ (int)$discount }}%)</span>
                    <span>(-) {{ $currency }}{{ number_format($discountamount, 2) }}</span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; opacity: 0.8;">
                    <span>Shipping</span>
                    <span>(+) {{ $currency }}{{ number_format($shipping, 2) }}</span>
                </div>

                <div style="display: flex; justify-content: space-between; font-weight: 800; font-size: 18px; border-top: 1px dashed rgba(255,255,255,0.3); padding-top: 8px;">
                    <span>Total</span>
                    <span>{{ $currency }}{{ number_format($grandtotal, 2) }}</span>
                </div>
            </div>


            <div class="summary-card">
                <div style="display: flex; justify-content: space-between; color: #4ade80; margin-bottom: 5px;">
                    <strong style="font-size: 13px;">Paid</strong>
                    <span style="font-weight: 700;">{{ $currency }}{{ number_format($record->paid_amount, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: #fb7185; border-top: 1px dashed rgba(255,255,255,0.3); padding-top: 8px;">
                    <strong style="font-size: 13px;">Due</strong>
                    <span style="font-weight: 700;">{{ $currency }}{{ number_format($record->due_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <div style="margin-top: 40px; text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 15px;">
            <strong>Mobile no: 9376550796</strong> <br>
            Printed on: {{ now()->format('d-m-Y H:i') }}
        </div>
    
    </div>
</div>

</x-filament::page>