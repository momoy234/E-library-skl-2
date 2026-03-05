    @extends('layouts.app')

    @section('content')

    <div class="space-y-8">

        <!-- Header Section -->
        {{-- AWAL --}}
        @if (session('success'))
        <script>
                Swal.fire({p
    title: "succes",
    text: "{{session('success')}}",
    icon: "succes",
    });
        </script>

        @endif
        {{-- AKHIR --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-white">Genre Management</h1>
                <p class="text-gray-400 text-sm mt-1">Manage your book genres easily</p>
            </div>

            <a href="{{ route('genre.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300">
                + Create New Genre
            </a>
        </div>

        <!-- Table Card -->
        <div class="bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-gray-300">

                    <!-- Table Head -->
                    <thead class="bg-gray-700 text-gray-200 uppercase text-sm tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Genre Name</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="divide-y divide-gray-700">
                        @foreach ($genres as $item)
                        <tr class="hover:bg-gray-700 transition duration-200">

                            <td class="px-6 py-4">
                                {{ $no++ }}
                            </td>

                            <td class="px-6 py-4 font-medium text-white">
                                {{ $item->name_genre }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-4">

                                    <!-- Edit Button -->
                                    <a href="{{ route('genre.edit', $item->id) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm transition">
                                        Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('genre.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this genre?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <!-- Empty State -->
            @if($genres->isEmpty())
            <div class="p-6 text-center text-gray-400">
                No genres found.
            </div>
            @endif

        </div>

    </div>

    @endsection
