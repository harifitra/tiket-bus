@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Data Booking</h1>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden">

<table class="w-full text-sm">

    <thead class="bg-slate-900 text-white">
        <tr>
            <th class="p-3">User</th>
            <th class="p-3">Bus</th>
            <th class="p-3">Rute</th>
            <th class="p-3">Kursi</th>
            <th class="p-3">Total</th>
            <th class="p-3">Status</th>
            <th class="p-3">Bukti</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($bookings as $booking)

        <tr class="border-b hover:bg-gray-50">

            <!-- USER -->
            <td class="p-3">
                {{ $booking->user->name }}
            </td>

            <!-- BUS -->
            <td class="p-3">
                {{ $booking->schedule->bus->nama_bus }}
            </td>

            <!-- ROUTE -->
            <td class="p-3">
                {{ $booking->schedule->route->kota_asal }}
                →
                {{ $booking->schedule->route->kota_tujuan }}
            </td>

            <!-- KURSI -->
            <td class="p-3">
                {{ $booking->nomor_kursi }}
            </td>

            <!-- TOTAL -->
            <td class="p-3">
                Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
            </td>

            <!-- STATUS -->
            <td class="p-3">

                @if($booking->status == 'lunas')
                    <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">
                        Lunas
                    </span>
                @else
                    <span class="bg-yellow-500 text-white px-2 py-1 rounded text-xs">
                        Pending
                    </span>
                @endif

            </td>

            <!-- BUKTI BAYAR -->
            <td class="p-3">

                @if ($booking->bukti_bayar)
                    <img src="{{ asset('bukti_bayar/' . $booking->bukti_bayar) }}"
                         class="w-14 h-14 object-cover rounded">
                @else
                    <span class="text-gray-400 text-xs">-</span>
                @endif

            </td>

            <!-- ACTION -->
            <td class="p-3">

                <div class="flex flex-col gap-1">

                    <!-- APPROVE -->
                    @if($booking->status == 'pending')
                    <form action="{{ route('bookings.approve', $booking->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <button class="bg-green-600 text-white px-2 py-1 rounded text-xs w-full">
                            Approve
                        </button>
                    </form>
                    @endif

                    <!-- DOWNLOAD TIKET -->
                    <button
                        onclick="downloadPDF(
                            '{{ $booking->user->name }}',
                            '{{ $booking->schedule->bus->nama_bus }}',
                            '{{ $booking->schedule->route->kota_asal }}',
                            '{{ $booking->schedule->route->kota_tujuan }}',
                            '{{ $booking->schedule->tanggal_berangkat }}',
                            '{{ $booking->schedule->jam_berangkat }}',
                            '{{ $booking->nomor_kursi }}',
                            '{{ $booking->total_harga }}'
                        )"
                        class="bg-blue-600 text-white px-2 py-1 rounded text-xs w-full">
                        Tiket
                    </button>

                </div>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</div>

@endsection