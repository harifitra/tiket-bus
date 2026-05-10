<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tiket Bus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <aside class="w-64 h-screen bg-slate-900 text-white fixed">

        <div class="p-6 border-b border-slate-700">

            <h1 class="text-3xl font-bold">
                Tiket Bus
            </h1>

            <p class="text-slate-400 mt-2 text-sm">
                Admin Panel
            </p>

        </div>

        <nav class="p-4">

            <ul class="space-y-2">

                <li>
                    <a href="/dashboard"
                       class="flex items-center p-3 rounded-lg
                              hover:bg-slate-800 transition">

                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/buses"
                       class="flex items-center p-3 rounded-lg
                              hover:bg-slate-800 transition">

                        Data Bus
                    </a>
                </li>

                <li>
                    <a href="/routes"
                       class="flex items-center p-3 rounded-lg
                              hover:bg-slate-800 transition">

                        Data Rute
                    </a>
                </li>

                <li>
                    <a href="/schedules"
                       class="flex items-center p-3 rounded-lg
                              hover:bg-slate-800 transition">

                        Jadwal
                    </a>
                </li>

                <li>
                    <a href="/bookings"
                       class="flex items-center p-3 rounded-lg
                              hover:bg-slate-800 transition">

                        Booking
                    </a>
                </li>

            </ul>

        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="ml-64 w-full min-h-screen">

        <!-- NAVBAR -->
        <div class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-gray-800">
                    Sistem Tiket Bus
                </h2>

            </div>

            <div class="flex items-center gap-4">

                <div class="text-right">

                    <p class="font-semibold text-gray-700">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-sm text-gray-400">
                        {{ Auth::user()->role }}
                    </p>

                </div>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        class="bg-red-500 hover:bg-red-600
                               text-white px-4 py-2 rounded-lg"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </div>

        <!-- PAGE CONTENT -->
        <div class="p-8">

            @yield('content')

        </div>

    </main>

</div>

</body>
</html>