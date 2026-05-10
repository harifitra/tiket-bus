<h1>Edit Jadwal</h1>

<form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
    @csrf
    @method('PUT')

    <select name="bus_id">
        @foreach ($buses as $bus)
            <option value="{{ $bus->id }}"
                {{ $schedule->bus_id == $bus->id ? 'selected' : '' }}>
                {{ $bus->nama_bus }}
            </option>
        @endforeach
    </select>

    <br><br>

    <select name="route_id">
        @foreach ($routes as $route)
            <option value="{{ $route->id }}"
                {{ $schedule->route_id == $route->id ? 'selected' : '' }}>
                {{ $route->kota_asal }} -
                {{ $route->kota_tujuan }}
            </option>
        @endforeach
    </select>

    <br><br>

    <input type="date" name="tanggal_berangkat"
        value="{{ $schedule->tanggal_berangkat }}"><br><br>

    <input type="time" name="jam_berangkat"
        value="{{ $schedule->jam_berangkat }}"><br><br>

    <input type="time" name="jam_tiba"
        value="{{ $schedule->jam_tiba }}"><br><br>

    <button type="submit">Update</button>
</form>