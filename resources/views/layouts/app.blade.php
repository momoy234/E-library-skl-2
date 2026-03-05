    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @vite(['resources/css/app.css','resources/js/app.js'])

    </head>
    <body class="bg-gray-900 text-gray-200">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 shadow-2xl flex flex-col">

            <!-- Logo / Title -->
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white tracking-wide">
                    📚LibraryApp
                </h1>
                <p class="text-sm text-gray-400">Admin Dashboard</p>
            </div>

            <!-- Menu -->
            <nav class="flex-1 p-5 space-y-2">

                <a href="/"
                class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition duration-300">
                    🏠 <span>Home</span>
                </a>

                <a href="/genre"
                class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition duration-300">
                    🎭 <span>Genre</span>
                </a>

                <a href="/authors"
                class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition duration-300">
                    ✍️ <span>Author</span>
                </a>

                <a href="/books"
                class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition duration-300">
                    📖 <span>Books</span>
                </a>

            </nav>

            <!-- Footer Sidebar -->
            <div class="p-5 border-t border-gray-700 text-sm text-gray-400">
                © {{ date('Y') }} Salim Project
            </div>

        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Top Navbar -->
            <nav class="bg-gray-800 shadow px-6 py-4 flex justify-between items-center border-b border-gray-700">

                <div>
                    <p class="text-gray-400 text-sm">Welcome back,</p>
                    <h2 class="text-lg font-semibold text-white">{{Auth::user()->name}}</h2>
                </div>

                <div class="flex items-center gap-4">
                    <button class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                        🔔
                    </button>

                    <a href="{{route('logout')}}"
                    class="bg-red-600 px-4 py-2 rounded-lg hover:bg-red-700 transition text-white">
                        Logout
                    </a>
                </div>

            </nav>

            <!-- Page Content -->
            <main class="p-8 bg-gray-900 flex-1">
                @yield('content')
            </main>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
    </html>
