@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded-xl shadow max-w-xl">

    <h1 class="text-xl font-bold mb-4">Tambah Bus</h1>

    <form action="{{ route('buses.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="text-sm font-medium">Nama Bus</label>
            <input type="text" name="nama_bus"
                   class="w-full border p-2 rounded mt-1"
                   placeholder="Contoh: Bus Harapan Jaya" required>
        </div>

        <div>
            <label class="text-sm font-medium">Nomor Polisi</label>
            <input type="text" name="nomor_polisi"
                   class="w-full border p-2 rounded mt-1"
                   placeholder="B 1234 ABC" required>
        </div>

        <div>
            <label class="text-sm font-medium">Jumlah Kursi</label>
            <input type="number" name="jumlah_kursi"
                   class="w-full border p-2 rounded mt-1"
                   required>
        </div>

        <div>
            <label class="text-sm font-medium">Tipe Bus</label>
            <input type="text" name="tipe_bus"
                   class="w-full border p-2 rounded mt-1"
                   placeholder="Executive / VIP / Economy"
                   required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>

    </form>

</div>

@endsection