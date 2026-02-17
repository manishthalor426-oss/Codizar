<x-filament::page>

<style>
    /* ================= SCREEN UI STYLE ================= */
    .force-grid {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 20px !important;
        width: 100% !important;
        align-items: start !important;
    }

    .invoice-table thead th {
        background-color: #4b5563 !important;
        color: #ffffff !important;
        font-weight: 600;
        text-align: center;
        padding: 12px 10px;
    }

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

    .m { margin-left:20px; }
    .ma { margin-left:35px; }
    .me { margin-left:25px; }
    .mf { margin-left:12px; }

    .summary-wrapper {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 20px;
    }

    /* Screen par dark dikhega */
    .summary-card {
        background: #1e293b !important;
        color: white !important;
        padding: 15px 20px;
        border-radius: 12px;
        width: 250px;
        border: 1px solid #cbd5e1 !important;
    }

    /* ================= 100% CLEAN PRINT LOGIC ================= */
    @media print {
        body * {
            visibility: hidden !important;
        }

        #printable-content, #printable-content * {
            visibility: visible !important;
        }

        #printable-content {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            background: white !important;
        }

        /* ❌ Print me Black background hatane ke liye fix */
        .summary-card {
            background: transparent !important; /* Background hata diya */
            color: black !important; /* Text black kar diya */
            border: 1px solid #000 !important; /* Border patli kar di */
        }

        .summary-card span, .summary-card strong {
            color: black !important;
        }

        .invoice-table thead th {
            background-color: #f3f4f6 !important; /* Header light grey kar diya */
            color: black !important;
            border: 1px solid #000 !important;
        }

        .no-print {
            display: none !important;
        }

        @page {
            size: A4;
            margin: 10mm;
        }
    }
</style>

@php
$currency = match(auth()->user()?->business?->currency){
    'INR' => '₹',
    'USD' => '$',
    default => '₹'
};
@endphp

<div id="printable-content">
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        
        <div class="flex justify-between items-center p-4 border-b bg-gray-50/50">
            <div class="text-sm font-bold">
                <span class="text-gray-500">Reference:</span> {{ $record->reference }}
            </div>
            <button onclick="window.print()" class="no-print px-4 py-1.5 text-xs font-bold border rounded bg-white hover:bg-gray-50">
                Print Invoice
            </button>
        </div>

        <div class="p-6">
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
                        <div><span>Date:</span> <span class="text-gray-600 ma">{{ $record->date->format('d M, Y') }}</span></div>
                        <div><span>Status:</span> <span class="font-bold text-green-600 me">{{ $record->status }}</span></div>
                        <div><span>Payment:</span> <span class="font-bold mf">{{ $record->payment_status }}</span></div>
                    </div>
                </div>
            </div>
<br>
            <hr class="my-6"><br>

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
                        @foreach($record->purchasreturneitems as $item)
                        <tr>
                            <td class="p-3">
                                <div class="font-bold">{{ $item->product->product_name }}</div>
                                <span class="product-badge">{{ $item->product->code }}</span>
                            </td>
                            <td class="text-center p-3">{{ $currency }}{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-center p-3 font-bold">{{ $item->quantity }}</td>
                            <td class="text-center p-3">{{ $currency }}{{ number_format($item->discount, 2) }}</td>
                            <td class="text-center p-3">{{ $currency }}{{ number_format($item->tax, 2) }}</td>
                            <td class="text-right p-3 font-black bg-gray-50/30">{{ $currency }}{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @php
                $subtotal = $record->purchasreturneitems->sum(fn($item) => $item->unit_price * $item->quantity);
                $discount = $record->discount ?? 0;
                $tax      = $record->tax ?? 0;
                $discountamount = ($subtotal * $discount) / 100;
                $tdiscount = $subtotal - $discountamount;
                $taxamount = ($tdiscount * $tax) / 100;
                $shipping = $record->shipping ?? 0;
                $grandtotal = $tdiscount + $taxamount + $shipping;
            @endphp

            <div class="summary-wrapper">
                <div class="summary-card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px;">
                        <span>Tax ({{ (int)$tax }}%)</span>
                        <span>(+) {{ $currency }}{{ number_format($taxamount, 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px;">
                        <span>Discount ({{ (int)$discount }}%)</span>
                        <span>(-) {{ $currency }}{{ number_format($discountamount, 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px;">
                        <span>Shipping</span>
                        <span>(+) {{ $currency }}{{ number_format($shipping, 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-weight: 800; font-size: 18px; border-top: 1px dashed rgba(0,0,0,0.2); padding-top: 8px;">
                        <span>Total</span>
                        <span>{{ $currency }}{{ number_format($grandtotal, 2) }}</span>
                    </div>
                </div>

                <div class="summary-card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <strong style="font-size: 13px;">Paid</strong>
                        <span style="font-weight: 700;">{{ $currency }}{{ number_format($record->paid_amount, 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-top: 1px dashed rgba(0,0,0,0.2); padding-top: 8px;">
                        <strong style="font-size: 13px;">Due</strong>
                        <span style="font-weight: 700;">{{ $currency }}{{ number_format($record->due_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <div style="margin-top: 40px; text-align: center; font-size: 11px; color: #666; border-top: 1px solid #eee; padding-top: 15px;">
                <strong>Mobile no: 9376550796</strong> <br>
                Printed on: {{ now()->format('d-m-Y H:i') }}
            </div>
        </div>
    </div>
</div>

</x-filament::page>