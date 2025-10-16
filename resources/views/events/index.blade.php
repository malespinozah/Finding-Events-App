<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">All Events</h1>
        @php
            // Agrupamos los eventos por mes (Enero, Febrero, etc.)
            $groupedEvents = $events->groupBy(function($event) {
                return \Carbon\Carbon::parse($event->event_date)->format('F');
            });
        @endphp

        @forelse($groupedEvents as $month => $monthEvents)
            <h2 class="text-2xl font-semibold text-green-600 mt-10 mb-4">{{ $month }}</h2>

            <ul class="space-y-4">
                @foreach($monthEvents as $event)
                    <li class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
                        <h3 class="text-xl font-semibold text-gray-800">{{ $event->event_name }}</h3>
                        <p class="text-sm text-gray-500 mb-2">
                            Posted by: 
                            <a href="{{ route('profile.show', $event->user->id) }}" class="text-green-600 hover:underline">
                                {{ $event->user->name }}
                            </a>
                        </p>
                        @if($event->event_description)
                            <p class="text-gray-600 mb-1">{{ $event->event_description }}</p>
                        @endif

                        <p class="text-sm text-gray-500">
                            City: {{ $event->city?->name ?? '—' }} <br>
                            Date: {{ $event->event_date }} — Time: {{ $event->event_time }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Price: {{ $event->event_price !== null ? '$'.number_format($event->event_price, 2) : 'Free' }}
                        </p>

                        @if($event->event_address)
                            <p class="text-sm text-gray-500">Address: {{ $event->event_address }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @empty
            <p class="text-center text-gray-500">No events available yet.</p>
        @endforelse
    </div>
</x-app-layout>