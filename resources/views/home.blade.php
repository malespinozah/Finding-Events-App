<x-app-layout>
    <!-- Hero Section -->
    <div class="bg-gray-50 fe-banner-padding banner-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold text-white">Finding Events App</h1>
            <p class="mt-4 text-lg text-gray-600">Welcome to this app! Your new favourite app to look for new events nearby.</p>
        </div>
    </div>

    <!-- Two Columns Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Columna 1 -->
        <div class="p-6 bg-white shadow rounded-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Events in all cities in Toronto</h2>
            <p class="text-gray-600 mb-4">
                Now you can see all events taking place in each city from Toronto. You can also add and update new events. Create your own event now!
            </p>
            <a href="{{ route('register') }}"
               class="inline-block px-6 py-3 bg-green-500 text-white rounded-lg shadow hover:bg-green-600 transition">
               Create My Event
            </a>
        </div>

        <!-- Columna 2 -->
        <div class="p-6 bg-white shadow rounded-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Find all the events available!</h2>
            <p class="text-gray-600 mb-4">
                Discover new events without worrying too much about the location. Who knows? Maybe it can take you to places you have never visited before.
            </p>
            <a href="#"
               class="inline-block px-6 py-3 bg-green-500 text-white rounded-lg shadow hover:bg-green-600 transition">
               Events
            </a>
        </div>
    </div>
</x-app-layout>