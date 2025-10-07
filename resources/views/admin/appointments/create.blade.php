<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Appointment') }}
        </h2>
    </x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.appointments.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Manual Info -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient Name</label>
                        <input type="text" name="manual_name" required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm"/>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" name="manual_phone" required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm"/>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Age</label>
                        <input type="number" name="manual_age" required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm"/>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Gender</label>
                        <select name="manual_gender" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm">
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Department -->
                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700">Department</label>
                        <select name="department_id" id="department_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm">
                            <option value="">Select Department</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Doctor -->
                    <div>
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700">Doctor</label>
                        <select name="doctor_id" id="doctor_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm">
                            <option value="">Select Doctor</option>
                        </select>
                    </div>

                    <!-- Schedule -->
                    <div>
                        <label for="schedule_id" class="block text-sm font-medium text-gray-700">Available Schedules</label>
                        <select name="schedule_id" id="schedule_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm">
                            <option value="">Select a doctor first</option>
                        </select>
                    </div>

                    <div class="flex justify-between">
                        <!-- Back to Dashboard -->
    <a href="{{ route('admin.dashboard') }}" 
       class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
        Back to Dashboard
    </a>
    
                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            Create Appointment
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- ✅ JavaScript -->
    <script>
        // Department -> Doctor load
        document.getElementById('department_id').addEventListener('change', function () {
            let departmentId = this.value;
            let doctorSelect = document.getElementById('doctor_id');
            let scheduleSelect = document.getElementById('schedule_id');

            doctorSelect.innerHTML = '<option value="">Loading...</option>';
            scheduleSelect.innerHTML = '<option value="">Select a doctor first</option>';

            if (departmentId) {
                fetch(`/get-doctors/${departmentId}`)
                    .then(response => response.json())
                    .then(data => {
                        doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
                        if (data.length === 0) {
                            doctorSelect.innerHTML = '<option value="">No Doctor Found</option>';
                        } else {
                            data.forEach(function (doctor) {
                                let option = document.createElement('option');
                                option.value = doctor.id;
                                option.textContent = doctor.name;
                                doctorSelect.appendChild(option);
                            });
                        }
                    });
            }
        });

        // Doctor -> Schedule load
        document.getElementById('doctor_id').addEventListener('change', function () {
            let doctorId = this.value;
            let scheduleSelect = document.getElementById('schedule_id');

            scheduleSelect.innerHTML = '<option value="">Loading schedules...</option>';

            if (doctorId) {
                fetch(`/get-schedules/${doctorId}`)
                    .then(response => response.json())
                    .then(data => {
                        scheduleSelect.innerHTML = '<option value="">Select Schedule</option>';
                        if (data.length === 0) {
                            scheduleSelect.innerHTML = '<option value="">No schedules found</option>';
                        } else {
                            data.forEach(function (schedule) {
                                let option = document.createElement('option');
                                option.value = schedule.id;
                                option.textContent =
                                    `${schedule.day_of_week} (${schedule.start_time} - ${schedule.end_time}), Max: ${schedule.max_patients}`;
                                scheduleSelect.appendChild(option);
                            });
                        }
                    });
            }
        });
    </script>
</x-app-layout>
