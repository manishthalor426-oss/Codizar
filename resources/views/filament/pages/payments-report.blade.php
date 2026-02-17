<x-filament::page>

{{ $this->form }}

<style>
    {{-- .man:hover { color: black; }
    tr:nth-child(even) { background-color: #f2f2f2; }
    tr:hover { background-color: #f2f2f2; }
    table, th, td, tr {
    user-select: none; --}}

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

}


</style>

@php
    $currency = match(auth()->user()?->business?->currency){
        'INT' => '₹',
        'USD' => '$',
        default => '₹',
    };
    $totalPaid = 0;
@endphp

@if ($this->Sale_payment === 'sales')

    <x-filament::card class="mt-5">

      
<div class="mt-6 overflow-x-auto rounded-lg shadow-sm
            border border-gray-200 dark:border-gray-700" style="margin-top: -6px;">

    <table class="w-full border-collapse text-sm
                  bg-white dark:bg-gray-900
                  text-gray-900 dark:text-gray-100" >

        <thead class="bg-gray-100 dark:bg-gray-800">
            <tr>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Date
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Reference
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Sale
                </th>
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Total
                </th>
               
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Payment Method
                </th>
            </tr>
        </thead>
       
        <tbody>
            @forelse (($this->paymentReport() ?? collect()) as $sale)
            @php
           
            $totalPaid += $sale->amount;

            @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800
                           even:bg-gray-50 dark:even:bg-gray-900 man">

                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->payment_date->format('d-m-Y') }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->reference }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->sales->reference ?? '-' }}
                    </td>
                    
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $currency }}{{ number_format($sale->amount, 2) }}
                    </td>
                   
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ ucfirst($sale->method) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"
                        class="text-center py-6 font-semibold
                               text-red-600 dark:text-red-400" style="color:red;">
                        No Sales Data Available!
                    </td>
                </tr>
            @endforelse
            <tr class="bg-gray-200 dark:bg-gray-800 font-bold">
     <td class="px-3 py-3 border text-center" colspan="4"></td>
                
    <td  class="px-3 py-3 border text-center">
     <span style="color: #1e3a8a;">Total   </span> =    {{ number_format($totalPaid, 2) }}
       
    </td>
        </tbody>

    </table>
</div>
    </x-filament::card>

    @elseif($this->Sale_payment === 'salereturn')
   <x-filament::card class="mt-5">

      
<div class="mt-6 overflow-x-auto rounded-lg shadow-sm
            border border-gray-200 dark:border-gray-700" style="margin-top: -6px;">

    <table class="w-full border-collapse text-sm
                  bg-white dark:bg-gray-900
                  text-gray-900 dark:text-gray-100" >

        <thead class="bg-gray-100 dark:bg-gray-800">
            <tr>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Date
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Reference
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Sale Return
                </th>
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Total
                </th>
               
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Payment Method
                </th>
            </tr>
        </thead>
       
        <tbody>
            @forelse (($this->paymentReport() ?? collect()) as $sale)
            @php
            $totalPaid += $sale->amount;
            @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800
                           even:bg-gray-50 dark:even:bg-gray-900 man">

                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->payment_date->format('d-m-Y') }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->reference }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->salesreturn->reference  ?? '-' }}
                    </td>
                    
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $currency }}{{ number_format($sale->amount, 2) }}
                    </td>
                   
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ ucfirst($sale->method) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"
                        class="text-center py-6 font-semibold
                               text-red-600 dark:text-red-400" style="color:red;">
                        No Sales Return Data Available!
                    </td>
                </tr>
            @endforelse
            <tr class="bg-gray-200 dark:bg-gray-800 font-bold">
     <td class="px-3 py-3 border text-center" colspan="4"></td>
                
    <td  class="px-3 py-3 border text-center">
     <span style="color: #1e3a8a;">Total   </span> =    {{ number_format($totalPaid, 2) }}
       
    </td>
        </tbody>

    </table>
</div>
    </x-filament::card>


    @elseif($this->Sale_payment === 'purchase')
    <x-filament::card class="mt-5">

      
<div class="mt-6 overflow-x-auto rounded-lg shadow-sm
            border border-gray-200 dark:border-gray-700" style="margin-top: -6px;">

    <table class="w-full border-collapse text-sm
                  bg-white dark:bg-gray-900
                  text-gray-900 dark:text-gray-100" >

        <thead class="bg-gray-100 dark:bg-gray-800">
            <tr>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Date
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Reference
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Purchase
                </th>
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Total
                </th>
               
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Payment Method
                </th>
            </tr>
        </thead>
       
        <tbody>
            @forelse (($this->paymentReport() ?? collect()) as $sale)
             @php
                $totalPaid += $sale->amount;
             @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800
                           even:bg-gray-50 dark:even:bg-gray-900 man">

                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->payment_date->format('d-m-Y') }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->reference }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->purchase->reference  ?? '-' }}
                    </td>
                    
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $currency }}{{ number_format($sale->amount, 2) }}
                    </td>
                   
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ ucfirst($sale->method) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"
                        class="text-center py-6 font-semibold
                               text-red-600 dark:text-red-400" style="color:red;">
                        No Purchase  Data Available!
                    </td>
                </tr>
            @endforelse
             <tr class="bg-gray-200 dark:bg-gray-800 font-bold">
     <td class="px-3 py-3 border text-center" colspan="4"></td>
                
    <td  class="px-3 py-3 border text-center">
     <span style="color: #1e3a8a;">Total   </span> =    {{ number_format($totalPaid, 2) }}
       
    </td>
        </tbody>

    </table>
</div>
    </x-filament::card>

@elseif($this->Sale_payment === 'purchasereturn')
<x-filament::card class="mt-5">

      
<div class="mt-6 overflow-x-auto rounded-lg shadow-sm
            border border-gray-200 dark:border-gray-700" style="margin-top: -6px;">

    <table class="w-full border-collapse text-sm
                  bg-white dark:bg-gray-900
                  text-gray-900 dark:text-gray-100" >

        <thead class="bg-gray-100 dark:bg-gray-800">
            <tr>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Date
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Reference
                </th>
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Purchase Return
                </th>
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Total
                </th>
               
               
                <th class="px-3 py-3 border border-gray-200 dark:border-gray-700 uppercase text-xs font-semibold">
                    Payment Method
                </th>
            </tr>
        </thead>
       
        <tbody>
            @forelse (($this->paymentReport() ?? collect()) as $sale)
             @php
                  $totalPaid += $sale->amount;
             @endphp
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800
                           even:bg-gray-50 dark:even:bg-gray-900 man">

                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->payment_date->format('d-m-Y') }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->reference }}
                    </td>
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $sale->purchasereturn->reference  ?? '-' }}
                    </td>
                    
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ $currency }}{{ number_format($sale->amount, 2) }}
                    </td>
                   
                    <td class="px-3 py-2 border dark:border-gray-700 text-center">
                        {{ ucfirst($sale->method) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"
                        class="text-center py-6 font-semibold
                               text-red-600 dark:text-red-400" style="color:red;">
                        No Purchase Return  Data Available!
                    </td>
                </tr>
            @endforelse
             <tr class="bg-gray-200 dark:bg-gray-800 font-bold">
     <td class="px-3 py-3 border text-center" colspan="4"></td>
                
    <td  class="px-3 py-3 border text-center">
     <span style="color: #1e3a8a;">Total   </span> =    {{ number_format($totalPaid, 2) }}
       
    </td>
        </tbody>

    </table>
</div>
    </x-filament::card>
@else
    <x-filament::card class="mt-5">
        <div >
            <p style="background-color:hsla(0, 100%, 50%, 0.5); color: white; height: 45px; border-radius: 5px; padding-top: 10px; padding-left: 10px;"> No Data Available!</p>
        </div>
    </x-filament::card>
@endif

</x-filament::page>
