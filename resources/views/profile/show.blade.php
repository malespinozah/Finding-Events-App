<x-app-layout>
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">
            {{ $user->name }}'s Profile
        </h1>

        <p class="text-gray-600 mb-8">
            Email: {{ $user->email }}
        </p>

        <h2 class="text-2xl font-semibold mb-4 text-green-600">
            Events created by {{ $user->name }}
        </h2>

        @forelse($events as $event)
            <div class="mb-6 p-6 bg-white rounded shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold text-gray-800">{{ $event->event_name }}</h3>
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
            </div>
        @empty
            <p class="text-gray-500">This user has not created any events yet.</p>
        @endforelse
    </div>
</x-app-layout>