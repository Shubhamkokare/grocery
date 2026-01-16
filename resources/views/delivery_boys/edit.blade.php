<h2>Edit Delivery Boy</h2>

<form method="POST" action="{{ route('deliveryboys.update', $deliveryBoy->id) }}">
@csrf

<input type="text" name="name" value="{{ $deliveryBoy->name }}"><br><br>
<input type="text" name="number" value="{{ $deliveryBoy->number }}"><br><br>
<input type="email" name="email" value="{{ $deliveryBoy->email }}"><br><br>

<select name="vehicle_type">
    <option value="Bike" @selected($deliveryBoy->vehicle_type=='Bike')>Bike</option>
    <option value="Cycle" @selected($deliveryBoy->vehicle_type=='Cycle')>Cycle</option>
</select><br><br>

<input type="text" name="vehicle_number" value="{{ $deliveryBoy->vehicle_number }}"><br><br>

<select name="is_active">
    <option value="1" @selected($deliveryBoy->is_active)>Active</option>
    <option value="0" @selected(!$deliveryBoy->is_active)>Inactive</option>
</select><br><br>

<button type="submit">Update</button>
</form>
