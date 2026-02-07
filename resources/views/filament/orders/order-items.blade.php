<x-filament-panels::page>
    <div class="flex gap-2 mb-4">
    <a href="{{ route('invoice.print', $this->order->id) }}"
       target="_blank"
       class="px-4 py-2 bg-gray-600 text-white rounded">
        Print Invoice
    </a>

    <a href="{{ route('invoice.pdf', $this->order->id) }}"
       class="px-4 py-2 bg-red-600 text-white rounded">
        Download PDF
    </a>
</div>

    <h2 class="text-xl font-bold mb-4">
        Order #{{ $this->order->id }} Items
    </h2>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Image</th>
                    <th class="p-2 border">Product</th>
                    <th class="p-2 border">Qty</th>
                    <th class="p-2 border">Price</th>
                    <th class="p-2 border">Total</th>
                </tr>
            </thead>
            <tbody>
@foreach($this->order->orderItems as $index => $item)
<tr class="h-20">
    <td class="p-2 border align-middle text-center">
        {{ $index + 1 }}
    </td>

    <td class="p-2 border align-middle">
        @if($item->product?->image)
            <img
                src="{{ asset('storage/' . $item->product->image) }}">            
        @else
            —
        @endif
    </td>

    <td class="p-2 border align-middle">
        {{ $item->product?->name }}
    </td>

    <td class="p-2 border align-middle text-center">
        {{ $item->quantity }}
    </td>

    <td class="p-2 border align-middle text-center">
        ₹{{ $item->price }}
    </td>

    <td class="p-2 border align-middle text-center">
        ₹{{ $item->price * $item->quantity }}
    </td>
</tr>
@endforeach
</tbody>

        </table>
    </div>
</x-filament-panels::page>
