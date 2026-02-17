<x-filament::page>


<style>
/* ================= SCREEN UI STYLE ================= */
.pos-card {
    font-family: 'Inter', sans-serif;
    background: #ffffff;
    max-width: 900px;
    margin: 20px auto;
    border-radius: 15px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    padding: 40px;
    color: #1e293b;
}

/* ✅ BUTTON FIX */
.no-print {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-bottom: 20px;
}

.brand-title {
    font-size: 28px;
    font-weight: 800;
    color: #4f46e5;
    text-align: center;
    margin-bottom: 25px;
    text-transform: uppercase;
}

.info-box {
    background: #f8fafc;
    border-radius: 10px;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
    border: 1px solid #f1f5f9;
}

.meta-label { font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
.meta-value { font-weight: 700; color: #1e293b; display: block; }

.modern-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
.modern-table th { text-align: left; padding: 12px; font-size: 11px; color: #64748b; border-bottom: 2px solid #f1f5f9; }
.modern-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

/* 🚀 Summary Layout Fix */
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

/* ================= PRINT FIX ================= */
@media print {
    body * { visibility: hidden !important; }
    #printable-invoice, #printable-invoice * { visibility: visible !important; }

    #printable-invoice {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 10mm;
        background: white;
    }

    .summary-card {
        background: #f1f5f9 !important;
        color: black !important;
        border: 1px solid #cbd5e1 !important;
    }

    /* ✅ BUTTONS WILL NOT PRINT */
    .no-print {
        display: none !important;
    }

    @page { size: A4; margin: 0; }
}

</style>

{{-- बाकी का code EXACT SAME hai --}}


@php
    $currency = match(auth()->user()?->business?->currency ?? 'INR'){
        'INR' => '₹', 'USD' => '$', default => '₹',
    };
@endphp

<div id="printable-invoice">
    
    <div class="no-print flex justify-end gap-3 mb-6" style="display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px;">
        <x-filament::button onclick="window.print()" icon="heroicon-m-printer"   style="background-color: green; color: white; display: flex;">
            Print Now
        </x-filament::button>
        <x-filament::button wire:click="sendInvoiceEmail" icon="heroicon-m-envelope" style="margin-right: 12%;">
           Send Email
        </x-filament::button>
    </div>

    <div class="pos-card">
        <h1 class="brand-title">POS INVOICE</h1>

        <div class="info-box">
            <div>
                <span class="meta-label">Customer</span>
                <span class="meta-value" style="font-size: 18px;">{{ $record->customer->name }}</span>
                <span class="meta-label" style="margin-top: 10px; display: block;">Status</span>
                <span style="color: {{ $record->due_amount > 0 ? '#dc2626' : '#16a34a' }}; font-weight: 800; font-size: 15px;">
                    {{ strtoupper($record->payment_status) }}
                </span>
            </div>
            <div style="text-align: right;">
                <span class="meta-label">Invoice Reference</span>
                <span class="meta-value">#{{ $record->reference }}</span>
                <span class="meta-label" style="margin-top: 10px; display: block;">Date</span>
                <span class="meta-value">{{ $record->date->format('d M, Y') }}</span>
            </div>
        </div>

        <table class="modern-table">
            <thead>
                <tr>
                    <th>Product Description</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($record->salereturnitmes as $item)
                <tr>
                    <td>
                        <div style="font-weight: 700;">{{ $item->product->product_name }}</div>
                        <div style="font-size: 10px; color: #94a3b8;">{{ $item->product->code }}</div>
                    </td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">{{ $currency }}{{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align: right; font-weight: 700;">{{ $currency }}{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @php
        $subtotal = $record->salereturnitmes->sum(fn($item) => 
            $item->unit_price * $item->quantity
    );
        $discount = $record->order_discount ?? 0;
        $tax      = $record->order_tax ?? 0;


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