<x-filament::card>
    <div class="flex gap-2 mb-4">
        <x-filament::button
            size="sm"
            :color="$filter === 'today' ? 'primary' : 'gray'"
            wire:click="$set('filter','today')">
            Today
        </x-filament::button>

        <x-filament::button
            size="sm"
            :color="$filter === 'month' ? 'primary' : 'gray'"
            wire:click="$set('filter','month')">
            This Month
        </x-filament::button>

        <x-filament::button
            size="sm"
            :color="$filter === 'year' ? 'primary' : 'gray'"
            wire:click="$set('filter','year')">
            This Year
        </x-filament::button>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <x-filament::card>
            <div class="text-sm text-gray-500">Total Products</div>
            <div class="text-2xl font-bold">{{ $products ?? 0 }}</div>
        </x-filament::card>

        <x-filament::card>
            <div class="text-sm text-gray-500">Total Customers</div>
            <div class="text-2xl font-bold">{{ $users ?? 0 }}</div>
        </x-filament::card>

        <x-filament::card>
            <div class="text-sm text-gray-500">Total Orders</div>
            <div class="text-2xl font-bold">{{ $orders ?? 0 }}</div>
        </x-filament::card>
    </div>
</x-filament::card>
