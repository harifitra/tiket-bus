@extends('layouts.app')

@section('content')

<h1>Booking Tiket</h1>

<!-- FORM SEARCH -->
<form method="GET" action="{{ route('bookings.create') }}">

    <input
        type="text"
        name="asal"
        placeholder="Kota Asal"
        value="{{ request('asal') }}"
    >

    <input
        type="text"
        name="tujuan"
        placeholder="Kota Tujuan"
        value="{{ request('tujuan') }}"
    >

    <input
        type="date"
        name="tanggal"
        value="{{ request('tanggal') }}"
    >

    <button type="submit">
        Cari
    </button>

</form>

<br><br>

<!-- FORM BOOKING -->
<form
    action="{{ route('bookings.store') }}"
    method="POST"
    enctype="multipart/form-data"
>

    @csrf

    <select name="schedule_id">

        @foreach ($schedules as $schedule)

            <option value="{{ $schedule->id }}">

                {{ $schedule->bus->nama_bus }}
                |

                {{ $schedule->route->kota_asal }}
                -

                {{ $schedule->route->kota_tujuan }}
                |

                Rp {{ $schedule->route->harga }}

            </option>

        @endforeach

    </select>

    <br><br>

    <h2 class="text-xl font-bold mb-4">
        Pilih Kursi
    </h2>

    <div class="grid grid-cols-4 gap-3 mb-5">

        @for ($i = 1; $i <= 40; $i++)

            @if (in_array($i, $bookedSeats))

                <button
                    type="button"
                    class="bg-red-500 text-white p-3 rounded"
                    disabled
                >
                    {{ $i }}
                </button>

            @else

                <button
                    type="button"
                    onclick="pilihKursi('{{ $i }}')"
                    class="bg-green-500 text-white p-3 rounded"
                >
                    {{ $i }}
                </button>

            @endif

        @endfor

    </div>

    <input
        type="hidden"
        name="nomor_kursi"
        id="nomor_kursi"
    >

    <!-- UPLOAD -->
    <label>
        Upload Bukti Pembayaran
    </label>

    <br>

    <input type="file" name="bukti_bayar">

    <br><br>

    <button type="submit">
        Booking
    </button>

</form>

<script>

function pilihKursi(nomor)
{
    document.getElementById('nomor_kursi').value = nomor;

    alert('Kursi ' + nomor + ' dipilih');
}

</script>

@endsection