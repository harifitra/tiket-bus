@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <h1 class="text-xl font-bold mb-4">Edit Bus</h1>

    <form action="{{ route('buses.update', $bus->id) }}" method="POST" class="space-y-4">

        @csrf
        @method('PUT')

        <div>
            <label class="text-sm font-medium">Nama Bus</label>
            <input type="text" name="nama_bus"
                   value="{{ $bus->nama_bus }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <div>
            <label class="text-sm font-medium">Nomor Polisi</label>
            <input type="text" name="nomor_polisi"
                   value="{{ $bus->nomor_polisi }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <div>
            <label class="text-sm font-medium">Jumlah Kursi</label>
            <input type="number" name="jumlah_kursi"
                   value="{{ $bus->jumlah_kursi }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <div>
            <label class="text-sm font-medium">Tipe Bus</label>
            <input type="text" name="tipe_bus"
                   value="{{ $bus->tipe_bus }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <div class="flex gap-2">

            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Update
            </button>

            <a href="{{ route('buses.index') }}"
               class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection