@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <h1 class="text-xl font-bold mb-4">Tambah Rute</h1>

    <form action="{{ route('routes.store') }}" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="kota_asal"
               class="w-full border p-2 rounded"
               placeholder="Kota Asal" required>

        <input type="text" name="kota_tujuan"
               class="w-full border p-2 rounded"
               placeholder="Kota Tujuan" required>

        <input type="number" name="jarak_km"
               class="w-full border p-2 rounded"
               placeholder="Jarak KM" required>

        <input type="number" name="harga"
               class="w-full border p-2 rounded"
               placeholder="Harga" required>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

@endsection