@extends('layouts.app')

@section('content')

<div class="mb-8">

    <h1 class="text-4xl font-bold text-gray-800">
        Dashboard Admin
    </h1>

    <p class="text-gray-500 mt-2">
        Selamat datang di sistem tiket bus.
    </p>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- BUS -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700
                text-white p-6 rounded-2xl shadow-lg">

        <h2 class="text-lg">
            Total Bus
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalBus }}
        </p>

    </div>

    <!-- ROUTE -->
    <div class="bg-gradient-to-r from-green-500 to-green-700
                text-white p-6 rounded-2xl shadow-lg">

        <h2 class="text-lg">
            Total Rute
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalRoute }}
        </p>

    </div>

    <!-- SCHEDULE -->
    <div class="bg-gradient-to-r from-purple-500 to-purple-700
                text-white p-6 rounded-2xl shadow-lg">

        <h2 class="text-lg">
            Total Jadwal
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalSchedule }}
        </p>

    </div>

    <!-- BOOKING -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-700
                text-white p-6 rounded-2xl shadow-lg">

        <h2 class="text-lg">
            Total Booking
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalBooking }}
        </p>

    </div>

    <!-- USER -->
    <div class="bg-gradient-to-r from-pink-500 to-pink-700
                text-white p-6 rounded-2xl shadow-lg">

        <h2 class="text-lg">
            Total User
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalUser }}
        </p>

    </div>

</div>

@endsection