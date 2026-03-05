    @extends('layouts.app')

    @section('content')

    <div class="space-y-8">

        <!-- Header -->
        {{-- AWAL --}}
        @if (session('success'))
        <script>
                Swal.fire({
    title: "succes",
    text: "{{session('success')}}",
    icon: "succes",
    });
        </script>

        @endif
        {{-- AKHIR --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-white">Author Management</h1>
                <p class="text-gray-400 text-sm mt-1">Manage all registered authors</p>
            </div>

            <a href="{{route('penulis.create')}}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300">
                + Add Author
            </a>
        </div>

        <!-- Table Card -->
        <div class="bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-gray-300">

                    <!-- Table Head -->
                    <thead class="bg-gray-700 text-gray-200 uppercase text-sm tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Author Name</th>
                            <th class="px-6 py-4">Age</th>
                            <th class="px-6 py-4">Address</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="divide-y divide-gray-700">
                        @foreach ($authors as $author)
                        <tr class="hover:bg-gray-700 transition duration-200">

                            <td class="px-6 py-4">
                                {{ $no++ }}
                            </td>

                            <td class="px-6 py-4 font-medium text-white">
                                {{ $author->name_author }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $author->age }}
                            </td>

                            <td class="px-6 py-4 text-gray-400">
                                {{ $author->alamat }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-3">

                                    <!-- Detail -->
                                    <a href="{{route('penulis.show', $author->id)}}"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                        Detail
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{route('penulis.edit', $author->id)}}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm transition">
                                        Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{route('penulis.destroy', $author->id)}}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this author?')">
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
            @if($authors->isEmpty())
            <div class="p-6 text-center text-gray-400">
                No authors found.
            </div>
            @endif

        </div>

    </div>

    @endsection
