@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <h1 class="text-xl font-bold mb-4">Edit Rute</h1>

    <form action="{{ route('routes.update', $route->id) }}" method="POST" class="space-y-4">

        @csrf
        @method('PUT')

        <!-- KOTA ASAL -->
        <div>
            <label class="text-sm font-medium">Kota Asal</label>
            <input type="text"
                   name="kota_asal"
                   value="{{ $route->kota_asal }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <!-- KOTA TUJUAN -->
        <div>
            <label class="text-sm font-medium">Kota Tujuan</label>
            <input type="text"
                   name="kota_tujuan"
                   value="{{ $route->kota_tujuan }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <!-- JARAK -->
        <div>
            <label class="text-sm font-medium">Jarak (KM)</label>
            <input type="number"
                   name="jarak_km"
                   value="{{ $route->jarak_km }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <!-- HARGA -->
        <div>
            <label class="text-sm font-medium">Harga</label>
            <input type="number"
                   name="harga"
                   value="{{ $route->harga }}"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <!-- BUTTON -->
        <div class="flex gap-2">

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Update
            </button>

            <a href="{{ route('routes.index') }}"
               class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection