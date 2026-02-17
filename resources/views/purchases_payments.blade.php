purchases_payments.blade.php

<div class="overflow-x-auto">
    <table class="w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-3 py-2 text-left">Date</th>
                <th class="px-3 py-2 text-left">Reference</th>
                <th class="px-3 py-2 text-right">Amount</th>
                <th class="px-3 py-2 text-left">Method</th>
                <th class="px-3 py-2 text-left">Note</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr class="border-t">
                    <td class="px-3 py-2">
                        {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                    </td>
                    <td class="px-3 py-2">{{ $payment->reference }}</td>
                    <td class="px-3 py-2 text-right font-semibold">
                        {{ $currency === 'INR' ? '₹' : '$' }} {{ number_format($payment->amount, 2) }}
                    </td>
                    <td class="px-3 py-2">{{ $payment->method }}</td>
                    <td class="px-3 py-2">{{ $payment->note ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-4 text-center text-gray-500">
                        No payments found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
