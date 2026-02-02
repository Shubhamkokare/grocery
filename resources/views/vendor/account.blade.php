
@extends('layouts.vendor')

@section('title', 'Add Product')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>Vendor Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6">💰 My Account</h2>

    @if($account->count() > 0)
        <table class="w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Vendor ID</th>
                    <th class="p-2 border">Balance</th>
                    <th class="p-2 border">Credit</th>
                    <th class="p-2 border">Debit</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Date</th>
                </tr>
            </thead>

            <tbody>
            @foreach($account as $row)
                <tr class="border-t text-center">
                    <td class="p-2 border">{{ $row->id }}</td>
                    <td class="p-2 border">{{ $row->vendor_id }}</td>
                    <td class="p-2 border text-green-600 font-semibold">
                        ₹{{ $row->balance }}
                    </td>
                    <td class="p-2 border text-blue-600">
                        ₹{{ $row->credit ?? 0 }}
                    </td>
                    <td class="p-2 border text-red-600">
                        ₹{{ $row->debit ?? 0 }}
                    </td>
                    <td class="p-2 border">
                        <span class="px-2 py-1 rounded text-white
                            {{ $row->status == 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ ucfirst($row->status) }}
                        </span>
                    </td>
                    <td class="p-2 border">
                        {{ $row->created_at->format('d M Y') }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p class="text-center text-gray-500">
            No account records found
        </p>
    @endif

</div>

</body>
</html>
@endsection
