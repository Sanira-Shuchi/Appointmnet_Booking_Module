<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Schedule
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <!-- Session Messages -->
                @if(session('error'))
                    <div class="mb-4 p-2 bg-red-100 text-red-800 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 p-2 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Edit Schedule Form -->
                <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Doctor -->
                    <div>
    <label class="block font-medium text-gray-700">Doctor:</label>
    <input type="text" 
           value="{{ $schedule->doctor->name }}" 
           class="border rounded w-full p-2 bg-gray-100" 
           readonly>
    <input type="hidden" name="doctor_id" value="{{ $schedule->doctor_id }}">
</div>

                    <!-- Day of Week -->
                    <div>
                        <label class="block font-medium text-gray-700">Day of Week:</label>
                        <input type="text" name="day_of_week" value="{{ $schedule->day_of_week }}" class="border rounded w-full p-2">
                    </div>

                    <!-- Start Time -->
                    <div>
                        <label class="block font-medium text-gray-700">Start Time:</label>
                        <input type="time" name="start_time" value="{{ $schedule->start_time }}" class="border rounded w-full p-2">
                    </div>

                    <!-- End Time -->
                    <div>
                        <label class="block font-medium text-gray-700">End Time:</label>
                        <input type="time" name="end_time" value="{{ $schedule->end_time }}" class="border rounded w-full p-2">
                    </div>

                    <!-- Max Patients -->
                    <div>
                        <label class="block font-medium text-gray-700">Max Patients:</label>
                        <input type="number" name="max_patients" value="{{ $schedule->max_patients }}" min="1" class="border rounded w-full p-2">
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update Schedule</button>
                        

<a href="{{ route('admin.dashboard') }}" 
       class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 transition">
        Cancel
    </a>


                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
