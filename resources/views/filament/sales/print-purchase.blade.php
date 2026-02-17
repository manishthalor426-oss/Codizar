{{-- resources/views/filament/sales/print-table.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>All data</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background: #f0f0f0; }
        .date-col {
    white-space: nowrap;
    width: 120px;
}

    </style>
</head>
<body>
    <h2>all data</h2>

    <table>
        <thead>
            <tr>
                <th class="date-col">Date</th>
                <th class="date-col">Reference</th>
                <th class="date-col">Supplier</th>
                <th class="date-col">Status</th>
                <th class="date-col">Total Amount</th>
                <th class="date-col">Paid Amount</th>
                <th class="date-col">Due Amount</th>
            </tr>
        </thead>
        @php
        $currency = match(auth()->user()?->business?->currency){
            'INR' => '₹',
            'USD' => '$',
             default => '₹',

        };
        @endphp
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td class="date-col">{{ $sale->purchase_date->format('d-m-Y') }}</td>
                <td class="date-col">{{ $sale->reference }}</td>
                <td class="date-col">{{ $sale->supplier->name ?? '' }}</td>
                <td class="date-col">{{ $sale->status }}</td>
                <td class="date-col">{{ $currency }} {{ $sale->grand_total }}</td>
                <td class="date-col">{{ $currency }} {{ $sale->paid_amount }}</td>
                <td class="date-col">{{ $currency }} {{ $sale->due_amount }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print(); // page load hote hi print dialog open
        }
    </script>
</body>
</html>
