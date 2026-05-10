@extends('layouts.app')

@section('content')

<h1 class="text-xl font-bold mb-4">Data Jadwal</h1>

<a href="{{ route('schedules.create') }}" class="text-blue-600">
    + Tambah Jadwal
</a>

<table class="w-full mt-4 text-sm text-left bg-white rounded-lg overflow-hidden shadow">

    <thead class="bg-slate-900 text-white">
        <tr>
            <th class="p-3">No</th>
            <th class="p-3">Rute</th>
            <th class="p-3">Bus</th>
            <th class="p-3">Tanggal</th>
            <th class="p-3">Jam</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach($schedules as $schedule)

        <tr class="border-b hover:bg-gray-50">

            <td class="p-3">{{ $loop->iteration }}</td>

            <td class="p-3">
                {{ $schedule->route->kota_asal }}
                →
                {{ $schedule->route->kota_tujuan }}
            </td>

            <td class="p-3">
                {{ $schedule->bus->nama_bus }}
            </td>

            <td class="p-3">
                {{ $schedule->tanggal_berangkat }}
            </td>

            <td class="p-3">
                {{ $schedule->jam_berangkat }}
            </td>

            <td class="p-3">
           
                <a href="{{ route('schedules.edit', $schedule->id) }}"
   class="text-blue-500 hover:underline">
    Edit
    </a>

                <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button class="text-red-500">
        Hapus
    </button>
</form>
                </form>
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection