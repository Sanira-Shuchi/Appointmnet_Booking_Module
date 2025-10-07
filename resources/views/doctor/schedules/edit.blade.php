<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Schedule') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('doctor.schedules.update', $schedule->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Day -->
                    <div class="mb-4">
                        <label for="day_of_week" class="block text-gray-700">Day</label>
                        <input type="text" name="day_of_week" id="day_of_week"
                               class="w-full border rounded px-3 py-2"
                               value="{{ old('day_of_week', $schedule->day_of_week) }}" required>
                    </div>

                    <!-- Start Time -->
                    <div class="mb-4">
                        <label for="start_time" class="block text-gray-700">Start Time</label>
                        <input type="time" name="start_time" id="start_time"
                               class="w-full border rounded px-3 py-2"
                               value="{{ old('start_time', $schedule->start_time) }}" required>
                    </div>

                    <!-- End Time -->
                    <div class="mb-4">
                        <label for="end_time" class="block text-gray-700">End Time</label>
                        <input type="time" name="end_time" id="end_time"
                               class="w-full border rounded px-3 py-2"
                               value="{{ old('end_time', $schedule->end_time) }}" required>
                    </div>

                    <!-- Max Patients -->
                    <div class="mb-4">
                        <label for="max_patients" class="block text-gray-700">Max Patients</label>
                        <input type="number" name="max_patients" id="max_patients"
                               class="w-full border rounded px-3 py-2"
                               value="{{ old('max_patients', $schedule->max_patients) }}" required>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            💾 Update
                        </button>
                        <a href="{{ route('doctor.schedules.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            ⬅ Back
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
