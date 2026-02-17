<x-filament::page>

{{ $this->form }}
<style>
     .man:hover { color: black; }

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #f2f2f2;
}

table, th, td, tr {
    user-select: none;
}

tr:focus, td:focus {
    outline: none !important;
    box-shadow: none !important;
}
 .info-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e3a8a;
    }
</style>
    <x-filament::card class="mt-5">


<div class="mt-6 overflow-x-auto rounded-lg shadow-sm
            border border-gray-200 dark:border-gray-700" style="margin-top: -6px;">

    <table class="w-full border-collapse text-sm
                  bg-white dark:bg-gray-900
                  text-gray-900 dark:text-gray-100">

        <thead class="bg-gray-100 dark:bg-gray-800">
            <tr>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Date
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Reference
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Supplier
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Status
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Total
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Paid
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Due
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Payment
                </th>
            </tr>
        </thead>

         @php
         $currency = match(auth()->user()?->business?->currency){
            'INT' => '₹',
            'USD' => '$',
            default => '₹',
        };
  
         $totalPaid = 0;
         $totalDue = 0;
        @endphp

        <tbody>
            @forelse ($this->getPurchase() as $purchase)
            @php
              
              $totalPaid += $purchase->paid_amount;
              $totalDue += $purchase->due_amount;

            @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800
                           even:bg-gray-50 dark:even:bg-gray-900 man">

                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $purchase->purchase_date->format('d-m-Y') }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $purchase->reference }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        <span class="info-title">{{ $purchase->supplier->name ?? '-' }}</span>
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ ucfirst($purchase->status) }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $currency }}{{ number_format($purchase->grand_total, 2) }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $currency }}{{ number_format($purchase->paid_amount, 2) }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $currency }}{{ number_format($purchase->due_amount, 2) }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        <span class="font-black text-gray-900"> {{ ucfirst($purchase->payment_status) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"
                        class="text-center py-6 font-semibold
                               text-red-600 dark:text-red-400" style="color:red;">
                        No Purchase Return Data Available!
                    </td>
                </tr>
            @endforelse
            <tr class="bg-gray-200 dark:bg-gray-800 font-bold">
     <td class="px-3 py-3 border text-center" colspan="5"></td>
                
    <td colspan="2" class="px-3 py-3 border text-center">
    <span style="color: #1e3a8a;"> Total Paid </span> =     {{ number_format($totalPaid, 2) }}
       
    </td>

   

    <td class="px-3 py-3 border text-center"><span style="color: #1e3a8a;">Total Due</span> = {{ number_format($totalDue) }}</td>

</tr>
        </tbody>
    </table>
</div>
</x-filament::card>
</x-filament::page>
