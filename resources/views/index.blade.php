    @extends('layouts.app')

    @section('content')

    <div class="space-y-8">

        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-white">Dashboard Overview</h1>
            <p class="text-gray-400">Welcome back 👋 Here’s what’s happening today.</p>
        </div>

        <!-- Statistic Cards -->
        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-gray-800 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-400 text-sm">Total Books</p>
                        <h2 class="text-3xl font-bold text-white mt-2">120</h2>
                    </div>
                    <div class="text-4xl">📚</div>
                </div>
            </div>

            <div class="bg-gray-800 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-400 text-sm">Total Authors</p>
                        <h2 class="text-3xl font-bold text-white mt-2">45</h2>
                    </div>
                    <div class="text-4xl">✍️</div>
                </div>
            </div>

            <div class="bg-gray-800 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-400 text-sm">Total Genres</p>
                        <h2 class="text-3xl font-bold text-white mt-2">12</h2>
                    </div>
                    <div class="text-4xl">🎭</div>
                </div>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-lg">
            <h2 class="text-xl font-semibold text-white mb-4">Quick Actions</h2>

            <div class="flex flex-wrap gap-4">

                <a href="{{ route('books.create') }}"
                class="bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-lg text-white transition">
                    + Add New Book
                </a>

                <a href="{{ route('penulis.create') }}"
                class="bg-green-600 hover:bg-green-700 px-5 py-3 rounded-lg text-white transition">
                    + Add New Author
                </a>

                <a href="{{ route('genre.create') }}"
                class="bg-purple-600 hover:bg-purple-700 px-5 py-3 rounded-lg text-white transition">
                    + Add New Genre
                </a>

            </div>
        </div>

        <!-- Recent Activity (Dummy Table) -->
        <div class="bg-gray-800 p-6 rounded-2xl shadow-lg">
            <h2 class="text-xl font-semibold text-white mb-4">Recent Activity</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-gray-400">
                    <thead class="border-b border-gray-700 text-gray-300">
                        <tr>
                            <th class="py-3">Title</th>
                            <th class="py-3">Author</th>
                            <th class="py-3">Year</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <tr>
                            <td class="py-3">Sample Book</td>
                            <td class="py-3">Dwi sasongko</td>
                            <td class="py-3">2026</td>
                        </tr>
                        <tr>
                            <td class="py-3">Another Book</td>
                            <td class="py-3">Micheal jhone</td>
                            <td class="py-3">2025</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @endsection
