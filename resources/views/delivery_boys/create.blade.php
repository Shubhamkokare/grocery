<h2>Add Delivery Boy</h2>

<form method="POST" action="{{ route('deliveryboys.store') }}">
@csrf

<input type="text" name="name" placeholder="Name" required><br><br>
<input type="text" name="number" placeholder="Mobile Number" required><br><br>
<input type="email" name="email" placeholder="Email"><br><br>

<select name="vehicle_type">
    <option value="Bike">Bike</option>
    <option value="Cycle">Cycle</option>
</select><br><br>

<input type="text" name="vehicle_number" placeholder="Vehicle Number"><br><br>

<select name="is_active">
    <option value="1">Active</option>
    <option value="0">Inactive</option>
</select><br><br>

<button type="submit">Save</button>
</form>
