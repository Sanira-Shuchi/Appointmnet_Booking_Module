<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <br><br>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="bg-light border-end" id="sidebar-wrapper" style="width:250px; min-height:100vh;">
            <div class="sidebar-heading fw-bold p-3">
                Quick Links
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.appointments.create') }}" class="list-group-item list-group-item-action"> Add Manual Appointments</a>
                <a href="" class="list-group-item list-group-item-action">Appoinments</a>
                <a href="#departments" class="list-group-item list-group-item-action">Departments</a>
                <a href="{{ route('admin.profile.show') }}" class="list-group-item list-group-item-action">
    Profile
</a>
                <a href="javascript:void(0);" onclick="toggleSupport()" class="list-group-item list-group-item-action">
    Support
</a>

<!-- Support Box -->
<div id="supportBox" class="hidden fixed bottom-5 right-5 bg-white border shadow-lg rounded p-4 w-80">
    <h4 class="font-semibold mb-2 text-gray-800">Support / Emergency</h4>
    <p class="text-gray-600 mb-1">📞 Phone: +880 1234 567890</p>
    <p class="text-gray-600 mb-3">✉️ Email: support@example.com</p>
    <button onclick="toggleSupport()" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm">
        Close
    </button>
</div>

            </div>
        </div>

        <!-- Main Content -->
        <div class="py-2 max-w-7xl mx-auto">
            @php
                $totalDoctors = \App\Models\Doctor::count();
                $totalUsers   = \App\Models\User::count();
            @endphp

            <!-- ✅ Top Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <!-- Total Doctors -->
                <div class="bg-white shadow rounded-lg p-4 text-center hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">Total Doctors</h3>
                    <p class="text-3xl font-extrabold text-blue-600">{{ $totalDoctors }}</p>
                </div>

                <!-- Total Users Card with Modal -->
                <div x-data="{ showUsers: false }">
                    <div class="bg-white shadow rounded-lg p-4 text-center hover:shadow-lg transition cursor-pointer" 
                        @click="showUsers = true">
                        <h3 class="text-lg font-bold mb-2">Total Users</h3>
                        <p class="text-3xl font-extrabold text-green-600">{{ $totalUsers }}</p>
                    </div>

                    <!-- User Modal -->
                    <div x-show="showUsers" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white w-11/12 md:w-3/4 lg:w-1/2 p-6 rounded shadow-lg relative">
                            <button @click="showUsers = false" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
                            <h2 class="text-xl font-bold mb-4">All Users</h2>

                            <div class="overflow-x-auto max-h-96">
                                <table class="min-w-full border text-sm">
                                    <thead>
                                        <tr class="bg-gray-100">
                                            <th class="border px-2 py-1">ID</th>
                                            <th class="border px-2 py-1">Name</th>
                                            <th class="border px-2 py-1">Email</th>
                                            <th class="border px-2 py-1">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(\App\Models\User::all() as $user)
                                        <tr>
                                            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <td class="border px-2 py-1">{{ $user->id }}</td>
                                                <td class="border px-2 py-1">
                                                    <input type="text" name="name" value="{{ $user->name }}" class="border rounded px-1 w-full">
                                                </td>
                                                <td class="border px-2 py-1">
                                                    <input type="email" name="email" value="{{ $user->email }}" class="border rounded px-1 w-full">
                                                </td>
                                                <td class="border px-2 py-1 flex gap-1">
                                                    <button type="submit" class="px-2 py-1 bg-blue-600 text-white rounded text-sm">Update</button>
                                            </form>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                                </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ Quick Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                <!-- Add Admin Card -->
                <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">Add Admins</h3>
                    <p class="text-gray-600 mb-4">Register and manage administrators.</p>
                    <a href="{{ route('admin.register') }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Go to Admin Registration
                    </a>
                </div>

                <!-- Add Doctor Card -->
                <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">Add Doctors</h3>
                    <p class="text-gray-600 mb-4">Register new doctors in the system.</p>
                    <a href="{{ route('doctor.register') }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Go to Doctor Registration
                    </a>
                </div>
            </div>

            @if(session('success'))
    <div class="mb-4 flex items-center bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold mr-2">Success!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
        <button type="button" class="absolute top-1 right-2 text-green-700 hover:text-green-900" onclick="this.parentElement.style.display='none';">
            &times;
        </button>
    </div>
@endif
            {{-- ✅ Department Add Form --}}
            <div class="max-w-2xl mx-auto mt-6 bg-white p-6 shadow rounded">
                <h3 class="text-lg font-bold mb-4">Add New Department</h3>

                <form action="{{ route('departments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                        <input type="file" name="image" class="w-full border-gray-300 rounded shadow-sm">
                    </div>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">
                        Add Department
                    </button>
                </form>
            </div>

            <div id="departments">
    {{-- Department section content --}}
</div>
            <div class="bg-white shadow rounded p-4 mb-6 mt-6">
                <h3 class="text-lg font-bold mb-3">Departments</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($departments as $dep)
                        <div class="flex flex-col items-center border p-4 rounded-lg shadow">
                            <!-- Image -->
                            @if($dep->image)
                                <img src="{{ asset('storage/' . $dep->image) }}" 
                                     alt="{{ $dep->name }}" 
                                     class="w-24 h-24 object-cover rounded-full mb-3">
                            @else
                                <div class="w-24 h-24 bg-gray-200 flex items-center justify-center rounded-full mb-3">
                                    📁
                                </div>
                            @endif

                            <!-- Name -->
                            <a href="#" class="department-link text-blue-600 font-semibold mb-2"
                               data-id="{{ $dep->id }}">
                                {{ $dep->name }}
                            </a>

                            <!-- Actions -->
                            <div class="flex space-x-2">
                                <a href="{{ route('departments.edit', $dep->id) }}"
                                   class="px-3 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form action="{{ route('departments.destroy', $dep->id) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this department?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Doctors (Dynamic Section) -->
            <div class="bg-white shadow rounded p-4 mb-6">
                <h3 class="text-lg font-bold mb-3">Doctors</h3>
                <div id="doctor-list">
                    <p>Select a department to view doctors</p>
                </div>
            </div>
        </div>  
        <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        @php
$today = \Carbon\Carbon::today();
$endDate = $today->copy()->addDays(6);

// সব appointments (Admin view)
$appointments = \App\Models\Appointment::with(['user','doctor','schedule'])
    ->whereBetween('appointment_date', [$today->toDateString(), $endDate->toDateString()])
    ->orderBy('appointment_date', 'asc')
    ->get();

// Day-wise grouping
$appointmentsByDay = $appointments->groupBy(function($appointment) {
    return $appointment->schedule->day_of_week 
           ?? \Carbon\Carbon::parse($appointment->appointment_date)->format('l');
});
@endphp

<div class="mt-8">
    <h4 class="text-lg font-semibold mb-3 text-gray-800">📌 Upcoming Appointments (All Doctors)</h4>

    @if($appointments->count())
        @foreach($appointmentsByDay as $day => $dayAppointments)
            <div class="mb-6">
                <h5 class="font-semibold text-gray-700">{{ $day }}</h5>

                @php
                    // একই দিনের appointments doctor অনুযায়ী ভাগ
                    $appointmentsByDoctor = $dayAppointments->groupBy(function($appt) {
                        return $appt->doctor?->name ?? 'Unknown Doctor';
                    });
                @endphp

                @foreach($appointmentsByDoctor as $doctorName => $doctorAppointments)
                    <div class="mb-4 p-4 bg-gray-50 rounded shadow-sm">
                        <h6 class="font-semibold text-gray-600 mb-2">👨‍⚕️ Doctor: {{ $doctorName }}</h6>
                        <ul class="space-y-2">
                            @php $serial = 1; @endphp
                            @foreach($doctorAppointments as $appointment)
                                <li class="p-3 bg-gray-100 rounded-lg flex justify-between items-center">
                                    <div>
                                        <span class="font-semibold">#{{ $serial }} - {{ $appointment->user?->name ?? $appointment->manual_name ?? 'N/A' }}</span>
                                        <span class="block text-xs text-gray-500">📞 {{ $appointment->user?->phone ?? $appointment->manual_phone ?? 'N/A' }}</span>
                                        <span class="block text-xs text-gray-500">🎂 {{ $appointment->user?->age ?? $appointment->manual_age ?? 'N/A' }}</span>
                                        <span class="block text-xs text-gray-500">⚧ {{ $appointment->user?->gender ?? $appointment->manual_gender ?? 'N/A' }}</span>

                                        {{-- Status Update Form --}}
                                        <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" class="mt-2 flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="border rounded px-2 py-1 text-sm">
                                                <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $appointment->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                            <button type="submit" class="bg-blue-500 text-white px-2 py-1 text-xs rounded hover:bg-blue-600">
                                                Update
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Appointment Time --}}
                                    <span class="text-sm text-gray-600">
                                        @if($appointment->schedule)
                                            {{ \Carbon\Carbon::parse($appointment->appointment_time ?? $appointment->schedule->start_time)->format('h:i A') }}
-
{{ \Carbon\Carbon::parse($appointment->schedule->end_time)->format('h:i A') }}
                                        @else
                                            <span class="text-gray-400">No schedule</span>
                                        @endif
                                    </span>
                                </li>
                                @php $serial++; @endphp
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        @endforeach
    @else
        <p class="text-gray-500">No upcoming appointments.</p>
    @endif
</div>

    </div>
</div>


    </div>
    
</x-app-layout>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const links = document.querySelectorAll(".department-link");
    const doctorList = document.getElementById("doctor-list");

    links.forEach(link => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            let departmentId = this.getAttribute("data-id");

            fetch(`/departments/${departmentId}/doctors-with-schedules`)
                .then(response => response.text())
                .then(html => {
                    doctorList.innerHTML = html;
                });
        });
    });
});


</script>
<script>
function toggleSupport() {
    const box = document.getElementById('supportBox');
    box.classList.toggle('hidden');
}
</script>
<script src="//unpkg.com/alpinejs" defer></script>    