<x-filament::card>
    <div class="grid grid-cols-2 gap-6">

        {{-- Customers --}}
        <div>
            <h2 class="text-green-600 font-bold text-lg mb-3">
                Top Pending Customers
            </h2>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Customer</th>
                        <th class="text-right py-2">Pending</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->getData()['customerpending'] as $customer)
                        <tr class="border-b">
                            <td class="py-2">{{ $customer->name }}</td>
                            <td class="py-2 text-right font-semibold">
                                ₹ {{ number_format($customer->balance, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Suppliers --}}
        <div>
            <h2 class="text-red-600 font-bold text-lg mb-3">
                Top Pending Suppliers
            </h2>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Supplier</th>
                        <th class="text-right py-2">Pending</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->getData()['supplierpending'] as $supplier)
                        <tr class="border-b">
                            <td class="py-2">{{ $supplier->name }}</td>
                            <td class="py-2 text-right font-semibold">
                                ₹ {{ number_format($supplier->balance, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-filament::card>
