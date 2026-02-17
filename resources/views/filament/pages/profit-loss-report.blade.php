<x-filament::page>
    <head><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"></head>

    {{ $this->form }}

    @php
       $card = 'flex items-center bg-white dark:bg-gray-900 rounded-xl shadow px-5 py-3';


        $amount = 'text-indigo-700 dark:text-indigo-400 font-bold text-lg';
        $label = 'text-gray-600 dark:text-gray-400 text-sm uppercase';

        $currency = match(auth()->user()?->business?->currency){
            'INT' => '₹',
            'USD' => '$',
            default => '₹',
        };
    @endphp

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- SALES --}}
        <div class="{{ $card }}">
            <div
         style="background-color:hsl(16, 100%, 52%); padding:6% 13px; margin-left:10px; border-radius:5px;"

                class="flex items-center justify-center w-14 h-14"
            >
                <x-heroicon-s-arrow-right-start-on-rectangle class="w-7 h-7 text-white"/>
            </div>
            <div style="margin-left:20px;">
                <h2 style="color:hsl(16, 100%, 52%);" class="{{ $amount }}">{{ $currency }}{{ number_format($this->report['sales']['amount'] ?? 0,2) }}</h2>
                <strong class="{{ $label }}" style="font-size: 13px">{{ $this->report['sales']['count'] }} Sales</strong>
            </div>
        </div>

        {{-- SALE RETURNS --}}
        <div class="{{ $card }}">
            <div
                        style="background-color:hsl(16, 100%, 52%); padding:6% 13px; margin-left:10px; border-radius:5px;"

                class="flex items-center justify-center w-14 h-14"
            >
                <x-heroicon-s-arrow-uturn-left class="w-7 h-7 text-white"/>
            </div>
            <div style="margin-left:20px;">
                <h2 class="{{ $amount }}" style="color:hsl(16, 100%, 52%);">{{ $currency }}{{ number_format($this->report['SalesReturn']['amount'] ?? 0,2)}}</h2>
                <strong class="{{ $label }}" style="font-size:13px;">{{ $this->report['SalesReturn']['count'] }} Sale Returns</strong>
            </div>
        </div>

        {{-- PROFIT --}}
        <div class="{{ $card }}">
            <div
                        style="background-color:hsl(16, 100%, 52%); padding:6% 13px; margin-left:10px; border-radius:5px;"

                class="flex items-center justify-center w-14 h-14 "
            >
                <x-heroicon-s-trophy class="w-7 h-7 text-white"/>
            </div>
            <div style="margin-left:20px;">
                <h2 class="{{ $amount }}" style="color:hsl(16, 100%, 52%);">{{ $currency }}{{ number_format($this->report['profit'] ?? 0,2) }}</h2>
                <strong class="{{ $label }}" style="font-size:13px;">Profit</strong>
            </div>
        </div>

        {{-- PURCHASE --}}
        <div class="{{ $card }}">
            <div
                       style="background-color:hsl(16, 100%, 52%); padding:6% 14px; margin-left:10px; border-radius:5px;"

                class="flex items-center justify-center w-14 h-14"
            >
                <x-heroicon-s-shopping-bag class="w-7 h-7 text-white"/>
            </div>
            <div style="margin-left:20px;">
                <h2 class="{{ $amount }}" style="color: hsl(16, 100%, 52%);">{{ $currency }}{{ number_format($this->report['purchase']['amount'] ?? 0,2) }}</h2>
                <strong class="{{ $label }}" style="font-size:13px;">{{ $this->report['purchase']['count'] }} Purchase</strong>
            </div>
        </div>

        {{-- PURCHASE RETURN --}}
        <div class="{{ $card }}">
            <div
                style="background-color:hsl(16, 100%, 52%); padding: 6% 13px; margin-left: 10px; border-radius: 5px;"
                class="flex items-center justify-center w-14 h-14"
            >
            <x-heroicon-s-arrow-uturn-right class="w-7 h-7 text-white"/>
            </div>
            <div style="margin-left:20px;">
                <h2 class="{{ $amount }}" style="color:hsl(16, 100%, 52%);">{{ $currency }}{{ number_format($this->report['PurchaseReturn']['amount'] ?? 0,2) }}</h2>
                <strong class="{{ $label }}" style="font-size:13px;">{{ $this->report['PurchaseReturn']['count'] }} Purchase Return</strong>
            </div>
        </div>


        <div class="{{ $card }}">
            <div
                style="background-color:hsl(16, 100%, 52%); padding: 6% 13px; margin-left: 10px; border-radius: 5px;"
                class="flex items-center justify-center w-14 h-14">
            <x-heroicon-s-arrow-up-on-square-stack class="w-7 h-7 text-white"/>
            </div>
            <div style="margin-left:20px;">
                <h2 class="{{ $amount }}" style="color:hsl(16, 100%, 52%);">{{ $currency }}{{ number_format($this->report['Expense'] ?? 0,2) }}</h2>
                <strong class="{{ $label }}" style="font-size:13px;">Expenses</strong>
            </div>
        </div>

        {{-- PAYMENTS RECEIVED --}}
<div class="{{ $card }}">
    <div
        style="background-color:hsl(16, 100%, 52%); padding:6% 14px; margin-left:10px; border-radius:5px;"
        class="flex items-center justify-center w-14 h-14"
    >
                    <x-heroicon-s-banknotes class="w-7 h-7 text-white"/>

    </div>
    <div style="margin-left:20px;">
        <h2 class="{{ $amount }}" style="color:hsl(16, 100%, 52%);">{{  $currency }}{{ number_format($this->report['paymentResevied'] ?? 0,2) }}</h2>
        <strong class="{{ $label }}" style="font-size:13px;">Payments Received</strong>
    </div>

</div>

{{-- PAYMENTS SENT --}}
<div class="{{ $card }}">
    <div
        style="background-color:hsl(16, 100%, 52%); padding:6% 14px; margin-left:10px; border-radius:5px;"
        class="flex items-center justify-center w-14 h-14"
    >
                    <x-heroicon-s-banknotes class="w-7 h-7 text-white"/>
        
    </div>
    <div style="margin-left:20px;">
        <h2 class="{{ $amount }}" style="color:hsl(16, 100%, 52%);">{{  $currency }}{{ number_format($this->report['paymentsent'] ?? 0,2) }}</h2>
        <strong class="{{ $label }}" style="font-size: 13px;">Payments Sent</strong>
    </div>
</div>

{{-- PAYMENTS NET --}}
<div class="{{ $card }}">
    <div
        style="background-color:hsl(16, 100%, 52%); padding:6% 9px; margin-left:10px; border-radius:5px;"
        class="flex items-center justify-center w-14 h-14"
    >
        <i class="fa fa-balance-scale" style="color:white; font-size:30px;"></i>
    </div>
    <div style="margin-left:20px;">
        <h2 class="{{ $amount }}" style="color: hsl(16, 100%, 52%);">{{  $currency }}{{ number_format($this->report['paymentnet'] ?? 0,2) }}</h2>
        <strong class="{{ $label }}" style="font-size:13px;">Net Payments</strong>
    </div>
</div>


    </div>

</x-filament::page>
