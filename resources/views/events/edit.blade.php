<x-app-layout>
    <div class="max-w-2xl mx-auto py-10">
        <h1 class="text-2xl font-bold mb-6">Edit Event</h1>

        <form action="{{ route('events.update', $event->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Select city -->
            <div>
                <label for="city_id" class="block text-sm font-medium">City</label>
                <select name="city_id" id="city_id" class="w-full border rounded p-2" required>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ $event->city_id == $city->id ? 'selected' : '' }}>
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Event name -->
            <div>
                <label class="block text-sm font-medium">Event Name</label>
                <input type="text" name="event_name" value="{{ $event->event_name }}" 
                       class="w-full border rounded p-2" required>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium">Description</label>
                <textarea name="event_description" class="w-full border rounded p-2">{{ $event->event_description }}</textarea>
            </div>

            <!-- Date and time -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Date</label>
                    <input type="date" name="event_date" value="{{ $event->event_date }}"
                           class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Time</label>
                    <input type="time" name="event_time" value="{{ $event->event_time }}"
                           class="w-full border rounded p-2" required>
                </div>
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium">Price</label>
                <div class="flex items-center space-x-2">
                    <!-- Price input -->
                    <input type="number" step="0.01" name="event_price" id="event_price"
                           value="{{ $event->event_price }}"
                           class="w-full border rounded p-2"
                           {{ $event->event_price === null ? 'disabled' : '' }}>

                    <!-- Checkbox for Free -->
                    <label class="inline-flex items-center space-x-1">
                        <input type="checkbox" id="free_checkbox" class="rounded"
                               {{ $event->event_price === null ? 'checked' : '' }}>
                        <span>Free</span>
                    </label>

                    <!-- Hidden field -->
                    <input type="hidden" name="is_free" id="is_free" value="{{ $event->event_price === null ? 1 : 0 }}">
                </div>
            </div>

            <!-- Address -->
            <div>
                <label class="block text-sm font-medium">Address</label>
                <input type="text" name="event_address" value="{{ $event->event_address }}"
                       class="w-full border rounded p-2">
            </div>

            <!-- Submit -->
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Update Event
            </button>
        </form>
    </div>
</x-app-layout>