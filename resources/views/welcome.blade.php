<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Bus</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

<!-- NAVBAR -->
<nav class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

        <h1 class="text-xl font-bold text-gray-800">
            Tiket Bus
        </h1>

        <div class="space-x-4">

            @auth
                <a href="{{ url('/dashboard') }}"
                   class="text-blue-600 font-medium">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="text-blue-600 font-medium">
                    Register
                </a>
            @endauth

        </div>

    </div>
</nav>

<!-- CONTENT -->
<main class="flex-grow flex items-center justify-center px-6">

    <div class="text-center max-w-xl">

        <h2 class="text-4xl font-bold text-gray-800">
            Selamat Datang di Tiket Bus
        </h2>

        <p class="mt-4 text-gray-600">
            Sistem pemesanan tiket bus online untuk mempermudah perjalanan Anda.
        </p>

        <div class="mt-8">

            @auth
                <a href="{{ url('/dashboard') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow">
                    Masuk Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow mr-2">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="border border-gray-400 px-6 py-3 rounded-lg">
                    Register
                </a>
            @endauth

        </div>

    </div>

</main>

<!-- FOOTER -->
<footer class="text-center py-6 text-gray-500 text-sm">
    © {{ date('Y') }} Tiket Bus
</footer>

</body>
</html>