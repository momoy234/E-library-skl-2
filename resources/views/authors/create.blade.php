    @extends('layouts.app')

    @section('content')

    <div class="flex justify-center items-center min-h-[80vh] px-4">

        <div class="w-full max-w-2xl bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-gray-700 px-8 py-6 border-b border-gray-600">
                <h2 class="text-2xl font-bold text-white text-center">
                    Create New Author
                </h2>
                <p class="text-gray-400 text-center text-sm mt-1">
                    Add a new author to your collection
                </p>
            </div>

            <!-- Form -->
            <div class="p-8">

                @if ($errors->any())
                    <div class="mb-6 bg-red-600/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('penulis.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">
                            Author Name
                        </label>
                        <input
                            type="text"
                            name="name_author"
                            required
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                                transition duration-300"
                            placeholder="Enter author name"
                        >
                    </div>

                    <!-- Age -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">
                            Age
                        </label>
                        <input
                            type="number"
                            name="age"
                            required
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                                transition duration-300"
                            placeholder="Enter age"
                        >
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">
                            Address
                        </label>
                        <input
                            type="text"
                            name="alamat"
                            required
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                                transition duration-300"
                            placeholder="Enter address"
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="pt-6 border-t border-gray-700 flex justify-between">

                        <a href="{{ route('penulis.index') }}"
                        class="bg-gray-600 hover:bg-gray-500 text-white px-6 py-3 rounded-xl transition duration-300">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300">
                            Save Author
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    @endsection
