<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Add Schedule</h2>
    <form method="POST" action="{{ route('schedules.store') }}">
        @csrf

        <select name="doctor_id" class="border p-2 rounded w-full mb-2">
            <option value="">Select Doctor</option>
            @foreach($doctors as $doc)
                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
            @endforeach
        </select>

        <input type="text" name="day_of_week" placeholder="Day (e.g. Monday)" class="border p-2 rounded w-full mb-2">
        <input type="time" name="start_time" class="border p-2 rounded w-full mb-2">
        <input type="time" name="end_time" class="border p-2 rounded w-full mb-2">
        <input type="number" name="max_patients" placeholder="Max Patients" class="border p-2 rounded w-full mb-2">

        <button class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
    </form>
</x-app-layout>
