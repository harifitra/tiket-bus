@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">Cari Jadwal Bus</h1>

<!-- FILTER -->
<form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-6">

    <input type="text" name="asal"
           placeholder="Kota Asal"
           class="border p-2 rounded">

    <input type="text" name="tujuan"
           placeholder="Kota Tujuan"
           class="border p-2 rounded">

    <input type="date" name="tanggal"
           class="border p-2 rounded">

    <button class="bg-blue-600 text-white rounded px-4 py-2">
        Cari
    </button>

</form>

<!-- LIST SCHEDULE -->
<div class="grid gap-4">

    @foreach($schedules as $schedule)

    <div class="bg-white p-4 rounded-xl shadow flex justify-between items-center">

        <!-- INFO -->
        <div>
            <h2 class="font-bold text-lg">
                {{ $schedule->route->kota_asal }}
                →
                {{ $schedule->route->kota_tujuan }}
            </h2>

            <p class="text-sm text-gray-500">
                {{ $schedule->bus->nama_bus }} | 
                {{ $schedule->tanggal_berangkat }} |
                {{ $schedule->jam_berangkat }}
            </p>

        </div>

        <!-- ACTION -->
        <div class="text-right">

            <p class="font-bold text-blue-600">
                Rp {{ number_format($schedule->route->harga) }}
            </p>

            <a href="{{ route('bookings.create', ['schedule_id' => $schedule->id]) }}"
               class="mt-2 inline-block bg-green-600 text-white px-3 py-1 rounded">
                Booking
            </a>

        </div>

    </div>

    @endforeach

</div>

@endsection