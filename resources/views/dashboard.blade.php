<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Dashboard summary card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 flex justify-between items-center">
                    <span class="text-gray-900">
                        You have {{ auth()->user()?->events()->count() ?? 0 }} events
                    </span>
                    <a href="{{ route('events.create') }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        + Create Event
                    </a>
                </div>
            </div>

            <!-- My Events section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-bold mb-4">My Events</h3>
                    @php
                        $events = auth()->user()?->events ?? collect();
                    @endphp

                    <ul class="space-y-4">
                        @forelse($events as $event)
                            <li class="p-6 bg-gray-50 shadow rounded-lg">
                                <h4 class="text-lg font-semibold">{{ $event->event_name }}</h4>
                                <p class="text-gray-500">{{ $event->event_date }} — {{ $event->event_time }}</p>

                                <div class="flex space-x-2 mt-2">
                                    <!-- Edit button -->
                                    <a href="{{ route('events.edit', $event->id) }}" 
                                       class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                        Edit
                                    </a>

                                    <!-- Delete button -->
                                    <form action="{{ route('events.destroy', $event->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this event?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <div class="text-center">
                                <p class="text-gray-500 mb-4">You have not posted any events yet.</p>
                                <a href="{{ route('events.create') }}" 
                                   class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                    Create first event
                                </a>
                            </div>
                        @endforelse
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>