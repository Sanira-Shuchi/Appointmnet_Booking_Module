<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Doctor Dashboard') }}
        </h2>
    </x-slot>
<div class="container-fluid py-4">
        <div class="d-flex">
            <!-- Sidebar -->
            <div class="bg-light border-end" id="sidebar-wrapper" style="width:250px; min-height:100vh;">
                <div class="sidebar-heading fw-bold p-3">
                    Quick Links
                </div>
                <div class="list-group list-group-flush">
                    <a href="#up" class="list-group-item list-group-item-action">My Appointments</a>
                    <a href="#doctor" class="list-group-item list-group-item-action">My Profile</a>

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

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow-md">

                {{-- Doctor Info --}}
                <h3 class="text-xl font-bold mb-4 text-gray-700" id=doctor>
                    Welcome,  {{ Auth::guard('doctor')->user()->name }}
                </h3>
                <p><strong>Email:</strong> {{ Auth::guard('doctor')->user()->email }}</p>
                <p><strong>Phone:</strong> {{ Auth::guard('doctor')->user()->phone ?? 'N/A' }}</p>

                <div class="mt-6 flex gap-4">
                    <a href="{{ route('doctor.edit') }}"
                       class="bg-blue-500 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-600">
                       ✏️ Edit Profile
                    </a>

                    <a href="{{ route('doctor.schedules.index') }}"
                       class="bg-green-500 text-white px-4 py-2 rounded-lg shadow hover:bg-green-600">
                       📅 Manage Schedule
                    </a>

                    <form action="{{ route('doctor.destroy') }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete your account?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-white px-4 py-2 rounded-lg shadow hover:bg-red-600">
                            🗑️ Delete Account
                        </button>
                    </form>
                </div>
@php
$today = \Carbon\Carbon::today();
$endDate = $today->copy()->addDays(6); // আজ থেকে 6 দিন পর পর্যন্ত

$appointments = Auth::guard('doctor')->user()
    ->appointments()
    ->with(['user','schedule'])
    ->whereBetween('appointment_date', [$today->toDateString(), $endDate->toDateString()])
    ->orderBy('appointment_date', 'asc')
    ->get();

// Day-wise grouping
$appointmentsByDay = $appointments->groupBy(function($appointment) {
    return $appointment->schedule->day_of_week ?? \Carbon\Carbon::parse($appointment->appointment_date)->format('l');
});
@endphp

<div class="mt-8">
    <h4 class="text-lg font-semibold mb-3 text-gray-800" id =up>📌 Upcoming Appointments</h4>

    @if($appointments->count())
        @foreach($appointmentsByDay as $day => $dayAppointments)
            <div class="mb-4">
                <h5 class="font-semibold text-gray-700">{{ $day }}</h5>
                <ul class="space-y-2">
                    @php $serial = 1; @endphp
                    @foreach($dayAppointments as $appointment)
                        <li class="p-3 bg-gray-100 rounded-lg shadow-sm flex justify-between items-center">
                            <div>
                                <span class="font-semibold">#{{ $serial }} - {{ $appointment->user?->name ?? $appointment->manual_name ?? 'N/A' }}</span>
                                <span class="block text-xs text-gray-500">📞 {{ $appointment->user?->phone ?? $appointment->manual_phone ?? 'N/A' }}</span>
                                <span class="block text-xs text-gray-500">🎂 {{ $appointment->user?->age ?? $appointment->manual_age ?? 'N/A' }}</span>
                                <span class="block text-xs text-gray-500">⚧ {{ $appointment->user?->gender ?? $appointment->manual_gender ?? 'N/A' }}</span>

                                {{-- Day of Week --}}
                                <span class="block text-xs text-gray-500">
                                    📅 Booked for: {{ $appointment->schedule?->day_of_week ?? Carbon::parse($appointment->appointment_date)->format('l') }}
                                </span>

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
    @else
        <p class="text-gray-500">No upcoming appointments.</p>
    @endif
</div>




            </div>
        </div>
    </div>
    <script>
function toggleSupport() {
    const box = document.getElementById('supportBox');
    box.classList.toggle('hidden');
}
</script>
    
</x-app-layout>
