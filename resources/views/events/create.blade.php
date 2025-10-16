<x-app-layout>
    <div class="max-w-2xl mx-auto py-10">
        <h1 class="text-2xl font-bold mb-6">Create New Event</h1>

        <!-- Form to create a new event -->
        <form action="{{ route('events.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Select city -->
            <div>
                <label for="city_id" class="block text-sm font-medium">City</label>
                <select name="city_id" id="city_id" class="w-full border rounded p-2" required>
                    <!-- Placeholder option -->
                    <option value="" disabled selected>Select your city</option>
                    
                    <!-- Dynamic list of cities -->
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Event name -->
            <div>
                <label class="block text-sm font-medium">Event Name</label>
                <input type="text" name="event_name" class="w-full border rounded p-2" required>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium">Description</label>
                <textarea name="event_description" class="w-full border rounded p-2"></textarea>
            </div>

            <!-- Date and time -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Date</label>
                    <input type="date" name="event_date" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Time</label>
                    <input type="time" name="event_time" class="w-full border rounded p-2" required>
                </div>
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium">Price</label>
                <div class="flex items-center space-x-2">
                    <!-- Price input -->
                    <input type="number" step="0.01" name="event_price" id="event_price" class="w-full border rounded p-2">

                    <!-- Checkbox for Free -->
                    <label class="inline-flex items-center space-x-1">
                        <input type="checkbox" id="free_checkbox" class="rounded">
                        <span>Free</span>
                    </label>
                    
                    <!-- Hidden field to submit free value -->
                    <input type="hidden" name="is_free" id="is_free" value="0">
                </div>            
            </div>

            <!-- Address -->
            <div>
                <label class="block text-sm font-medium">Address</label>
                <input type="text" name="event_address" class="w-full border rounded p-2">
            </div>

            <!-- Submit button -->
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Save Event
            </button>
        </form>
    </div>
</x-app-layout>