<h2>Delivery Boys</h2>

<a href="{{ route('deliveryboys.create') }}">➕ Add Delivery Boy</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Mobile</th>
        <th>Vehicle</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($deliveryBoys as $boy)
    <tr>
        <td>{{ $boy->name }}</td>
        <td>{{ $boy->number }}</td>
        <td>{{ $boy->vehicle_type }} ({{ $boy->vehicle_number }})</td>
        <td>{{ $boy->is_active ? 'Active' : 'Inactive' }}</td>
        <td>
            <a href="{{ route('deliveryboys.edit', $boy->id) }}">Edit</a>
        </td>
    </tr>
    @endforeach
</table>
