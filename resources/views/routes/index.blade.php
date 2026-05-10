@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Data Rute</h1>

    <a href="{{ route('routes.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Tambah Rute
    </a>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden">

<table class="w-full text-sm">

    <thead class="bg-slate-900 text-white">
        <tr>
            <th class="p-3">No</th>
            <th class="p-3">Kota Asal</th>
            <th class="p-3">Kota Tujuan</th>
            <th class="p-3">Jarak</th>
            <th class="p-3">Harga</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($routes as $route)

        <tr class="border-b hover:bg-gray-50">

            <td class="p-3">{{ $loop->iteration }}</td>

            <td class="p-3">{{ $route->kota_asal }}</td>

            <td class="p-3">{{ $route->kota_tujuan }}</td>

            <td class="p-3">{{ $route->jarak_km }} KM</td>

            <td class="p-3">
                Rp {{ number_format($route->harga, 0, ',', '.') }}
            </td>

            <td class="p-3 flex gap-2">

                <a href="{{ route('routes.edit', $route->id) }}"
                   class="text-blue-600 hover:underline">
                    Edit
                </a>

                <form action="{{ route('routes.destroy', $route->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin hapus?')">

                    @csrf
                    @method('DELETE')

                    <button class="text-red-600 hover:underline">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</div>

@endsection