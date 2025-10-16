<x-app-layout>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">Cities</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($cities as $city)
            <a href="{{ route('cities.show', $city->id) }}"
               class="block p-6 bg-white shadow rounded-lg hover:bg-green-50 transition transform hover:scale-105">
               <h2 class="text-xl font-semibold text-gray-700">{{ $city->name }}</h2>
            </a>
        @endforeach
    </div>
</div>
</x-app-layout>