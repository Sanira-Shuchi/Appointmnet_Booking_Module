<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Schedules') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('doctor.dashboard') }}" 
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                       ⬅ Cancel
                    </a>

                    <!-- Toggle Add Schedule Form -->
                    <button id="toggleFormBtn" 
                            class="bg-blue-500 text-white px-4 py-2 rounded">
                        ➕ Add New Schedule
                    </button>
                </div>

                <!-- Hidden Form (initially hidden) -->
                <div id="scheduleForm" class="mb-4 p-4 border rounded bg-gray-50 hidden">
                    <form action="{{ route('doctor.schedules.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Day</label>
                                <select name="day_of_week" class="w-full border rounded px-3 py-2">
                                    <option value="Saturday">Saturday</option>
                                    <option value="Sunday">Sunday</option>
                                    <option value="Monday">Monday</option>
                                    <option value="Tuesday">Tuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Start Time</label>
                                <input type="time" name="start_time" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">End Time</label>
                                <input type="time" name="end_time" class="w-full border rounded px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Max Patients</label>
                                <input type="number" name="max_patients" class="w-full border rounded px-3 py-2">
                            </div>
                        </div>

                        <button type="submit" 
                                class="bg-blue-600 text-white px-4 py-2 rounded mt-4">
                            Save Schedule
                        </button>
                    </form>
                </div>

                <!-- Schedules Table -->
                <table class="w-full border mt-4">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-3 py-2">Day</th>
                            <th class="border px-3 py-2">Start</th>
                            <th class="border px-3 py-2">End</th>
                            <th class="border px-3 py-2">Max Patients</th>
                            <th class="border px-3 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr>
                                <td class="border px-3 py-2">{{ $schedule->day_of_week }}</td>
                                <td class="border px-3 py-2">{{ $schedule->start_time }}</td>
                                <td class="border px-3 py-2">{{ $schedule->end_time }}</td>
                                <td class="border px-3 py-2">{{ $schedule->max_patients }}</td>
                                <td class="border px-3 py-2 flex gap-2">
                                    <a href="{{ route('doctor.schedules.edit',$schedule->id) }}"
                                       class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                                    <form action="{{ route('doctor.schedules.destroy',$schedule->id) }}" 
                                          method="POST"
                                          onsubmit="return confirm('Delete this schedule?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-3">No schedules yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <!-- Toggle Form Script -->
    <script>
        const toggleBtn = document.getElementById('toggleFormBtn');
        const formDiv = document.getElementById('scheduleForm');

        toggleBtn.addEventListener('click', () => {
            formDiv.classList.toggle('hidden');
        });
    </script>
</x-app-layout>
