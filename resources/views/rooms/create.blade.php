<form method="POST" action="{{ route('rooms.store') }}">
@csrf

<input name="room_number" placeholder="Room Number" required>
<input name="type" placeholder="Type" required>
<input name="price_per_night" placeholder="Price" required>
<input name="capacity" placeholder="Capacity" required>

<select name="status">
    <option>Available</option>
    <option>Occupied</option>
    <option>Maintenance</option>
</select>

<textarea name="description"></textarea>

<button type="submit">Save</button>
</form>