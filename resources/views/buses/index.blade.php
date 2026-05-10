@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-5">
    Data Bus
</h1>

<a href="{{ route('buses.create') }}"
   class="bg-blue-500 text-white px-4 py-2 rounded">
   Tambah Bus
</a>

<table class="w-full mt-5 bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-3">Nama Bus</th>
        <th>Nomor Polisi</th>
        <th>Jumlah Kursi</th>
        <th>Tipe</th>
        <th>Aksi</th>
    </tr>

    @foreach ($buses as $bus)
    <tr class="text-center border-t">
        <td class="p-3">{{ $bus->nama_bus }}</td>
        <td>{{ $bus->nomor_polisi }}</td>
        <td>{{ $bus->jumlah_kursi }}</td>
        <td>{{ $bus->tipe_bus }}</td>

        <td class="space-x-2">

            <a href="{{ route('buses.edit', $bus->id) }}"
               class="bg-yellow-400 px-3 py-1 rounded text-white">
               Edit
            </a>

            <form action="{{ route('buses.destroy', $bus->id) }}"
                  method="POST"
                  class="inline">

                @csrf
                @method('DELETE')

                <button class="bg-red-500 px-3 py-1 rounded text-white">
                    Hapus
                </button>

            </form>

        </td>
    </tr>
    @endforeach

</table>

@endsection