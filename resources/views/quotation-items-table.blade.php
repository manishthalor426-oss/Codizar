<style>
    .summary-box {
        background: #1e293b;
    color: white;
    padding: 15px 20px;
    border-radius: 12px;
    width: 250px;
        font-family: Inter, system-ui, sans-serif;
        font-size: 14px;
        line-height: 1.6;
        box-shadow: 0 12px 35px rgba(0,0,0,.35);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 4px 0;
    }

    .summary-box strong {
        font-weight: 600;
        color: #f9fafb;
    }

    .summary-box span {
        color: #e5e7eb;
        font-weight: 500;
    }

    .summary-box hr {
        border: none;
        border-top: 1px dashed rgba(255,255,255,.2);
        margin: 10px 0;
    }

    .summary-total {
        font-size: 20px;
        font-weight: 700;
        color: #ffffff;
    }
    .grand-total-row {
    display: flex;
    justify-content: space-between;
    font-weight: 900;
    font-size: 20px;
    padding-top: 8px;
}

.grand-total-row span {
    color: #ffffff !important;
    opacity: 1 !important;
}

</style>


@php
    $currency = match(auth()->user()?->business?->currency){
        'INR' => '₹',
        'USD' => '$',
        default => '₹',
    };
@endphp




<div style="width: 100%; display: flex; justify-content: flex-end; margin-left: 213%;">
    <div class="summary-box">


                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; opacity: 0.8;">

            <span>Tax ({{ $taxPercent ?? 0 }}%)</span>
            <span>(+) {{ $currency }}{{ $taxAmount ?? '0.00' }}</span>
        </div>

                <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; opacity: 0.8;">

            <span>Discount ({{ $discountPercent ?? 0 }}%)</span>
            <span>(-) {{ $currency }}{{ $discountAmount ?? '0.00' }}</span>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; opacity: 0.8;">
            <span>Shipping</span>
            <span>(+) {{ $currency }}{{ $shipping ?? '0.00' }}</span>
        </div>

        <hr>
<div class="grand-total-row">
    <span>Grand Total</span>
    <span>{{ $currency }}{{ $grandTotal ?? '0.00' }}</span>
</div>


    </div>
</div>
