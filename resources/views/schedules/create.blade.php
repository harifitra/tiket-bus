@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <h1 class="text-xl font-bold mb-4">Tambah Jadwal</h1>

    <form action="{{ route('schedules.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- BUS -->
        <div>
            <label class="text-sm font-medium">Bus</label>
            <select name="bus_id" class="w-full border p-2 rounded mt-1" required>
                <option value="">Pilih Bus</option>
                @foreach ($buses as $bus)
                    <option value="{{ $bus->id }}">
                        {{ $bus->nama_bus }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- ROUTE -->
        <div>
            <label class="text-sm font-medium">Rute</label>
            <select name="route_id" class="w-full border p-2 rounded mt-1" required>
                <option value="">Pilih Rute</option>
                @foreach ($routes as $route)
                    <option value="{{ $route->id }}">
                        {{ $route->kota_asal }} - {{ $route->kota_tujuan }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- TANGGAL -->
        <div>
            <label class="text-sm font-medium">Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat"
                   class="w-full border p-2 rounded mt-1" required>
        </div>

        <!-- JAM BERANGKAT -->
        <div>
            <label class="text-sm font-medium">Jam Berangkat</label>
            <input type="time" name="jam_berangkat"
                   class="w-full border p-2 rounded mt-1" required>
        </div>

        <!-- JAM TIBA -->
        <div>
            <label class="text-sm font-medium">Jam Tiba</label>
            <input type="time" name="jam_tiba"
                   class="w-full border p-2 rounded mt-1" required>
        </div>

        <!-- BUTTON -->
        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>

    </form>

</div>

@endsection