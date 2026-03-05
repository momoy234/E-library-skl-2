    @extends('layouts.app')

    @section('content')

    <div class="flex justify-center items-center min-h-[70vh]">

        <div class="w-full max-w-2xl bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-gray-700 px-8 py-6 border-b border-gray-600">
                <h2 class="text-2xl font-bold text-white text-center">
                    Author Detail
                </h2>
                <p class="text-gray-400 text-center text-sm mt-1">
                    Complete information about this author
                </p>
            </div>

            <!-- Body -->
            <div class="p-8 space-y-8">

                <!-- Name & Age -->
                <div class="text-center">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $penulis->name_author }}
                    </h3>

                    <span class="inline-block mt-3 bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-full shadow-md">
                        {{ $penulis->age }} Years Old
                    </span>
                </div>

                <!-- Info Section -->
                <div class="border-t border-gray-700 pt-6 space-y-6">

                    <div>
                        <h4 class="text-gray-400 text-sm uppercase tracking-wider">
                            Address
                        </h4>
                        <p class="text-lg text-gray-200 mt-1">
                            {{ $penulis->alamat }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-gray-400 text-sm uppercase tracking-wider">
                            Created At
                        </h4>
                        <p class="text-lg text-gray-200 mt-1">
                            {{ $penulis->created_at->format('d M Y') }}
                        </p>
                    </div>

                </div>

                <!-- Button -->
                <div class="pt-6 border-t border-gray-700 flex justify-center">
                    <a href="{{route('penulis.index')}}"
                    class="bg-gray-600 hover:bg-gray-500 text-white px-6 py-3 rounded-xl transition duration-300 shadow-lg">
                        ← Back to Authors
                    </a>
                </div>

            </div>

        </div>

    </div>

    @endsection
