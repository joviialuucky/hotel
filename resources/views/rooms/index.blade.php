
<table border="1">
    <tr>
        <th>Room Number</th>
        <th>Type</th>
        <th>Price</th>
        <th>Capacity</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    @foreach($rooms as $room)
    <tr>
        <td>{{ $room->room_number }}</td>
        <td>{{ $room->type }}</td>
        <td>{{ $room->price_per_night }}</td>
        <td>{{ $room->capacity }}</td>
        <td>
            @if($room->status == 'Available')
                <span style="color:green;">Available</span>
            @elseif($room->status == 'Occupied')
                <span style="color:red;">Occupied</span>
            @else
                <span style="color:orange;">Maintenance</span>
            @endif
        </td>

        <td>
            <a href="{{ route('rooms.edit', $room->id) }}">Edit</a>

            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach

    {{ $rooms->links() }}
</table>