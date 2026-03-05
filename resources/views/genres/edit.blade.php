    @extends('layouts.app')

    @section('content')

    <div class="flex justify-center items-center min-h-[70vh]">

        <div class="w-full max-w-xl bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-gray-700 px-8 py-6 border-b border-gray-600">
                <h2 class="text-2xl font-bold text-white text-center">
                    Edit Genre
                </h2>
                <p class="text-gray-400 text-center text-sm mt-1">
                    Update genre: <span class="text-white font-semibold">{{ $edit->name_genre }}</span>
                </p>
            </div>

            <!-- Form Body -->
            <div class="p-8">

                <form action="{{route('genre.update', $edit->id)}}" method="POST" class="space-y-6">
                    @method("PUT")
                    @csrf

                    <!-- Input Field -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">
                            Genre Name
                        </label>
                        <input
                            type="text"
                            name="name_genre"
                            value="{{$edit->name_genre}}"
                            required
                            class="w-full bg-gray-900 border border-gray-700 text-white px-4 py-3 rounded-xl
                                focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                                transition duration-300"
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="pt-6 border-t border-gray-700 flex justify-between">

                        <a href="{{route('genre.index')}}"
                        class="bg-gray-600 hover:bg-gray-500 text-white px-6 py-3 rounded-xl transition duration-300">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300">
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    @endsection
