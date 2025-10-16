<x-app-layout>
    <div class="banner-by-city city-{{$city->name}}">
        <h1 class="text-3xl font-bold mb-6 text-gray-600 bg-gray-100">Events in {{ $city->name }}</h1>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class style="display:flex; justify-content:space-between">
            <!-- Filtro por mes -->
            <form method="GET" class="mb-6">
                <label for="month" class="mr-2 font-medium text-gray-700">Filter by month:</label>
                    <select name="month" onchange="this.form.submit()"
                    class="p-2 border border-gray-300 rounded focus:ring focus:ring-green-300">
                        <option value="">All</option>
                        @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </form>

            <div>
                <a href="{{ route('cities.index') }}"
                class="inline-block px-6 py-2 bg-green-500 text-white font-medium rounded hover:bg-green-600 transition">
                Go back to Cities
                </a>
            </div>
        </div>

    <ul class="space-y-4">
        @forelse($events as $event)
            <li class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
                <h2 class="text-xl font-semibold text-gray-800 mb-1">{{ $event->event_name }}</h2>
                <p class="text-sm text-gray-500 mb-2">
                    Posted by: 
                    <a href="{{ route('profile.show', $event->user->id) }}" class="text-green-600 hover:underline">
                        {{ $event->user->name }}
                    </a>
                </p>
                <p class="text-gray-600 mb-1">{{ $event->event_description }}</p>
                <p class="text-sm text-gray-500">Date: {{ $event->event_date }} - Time: {{ $event->event_time }}</p>
                <p class="text-sm text-gray-500">Price: {{ $event->event_price !== null ? '$'.number_format($event->event_price, 2) : 'Free' }}</p>
                <p class="text-sm text-gray-500">Address: {{ $event->event_address }}</p>
            </li>
        @empty
            <li class="text-center text-gray-500">Events not found in this city.</li>
        @endforelse
    </ul>
</div>
</x-app-layout>