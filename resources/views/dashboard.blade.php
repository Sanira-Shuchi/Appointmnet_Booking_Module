<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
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
                    <a href="#apointmnets" class="list-group-item list-group-item-action">My Appointments</a>
                    <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action">My Profile</a>
                    <a href="#departments" class="list-group-item list-group-item-action">All Departments</a>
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
            <div class="p-4 w-full">

                {{-- 🟢 Session Messages --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                {{-- 🟢 End Messages --}}

                @php
                    $today = \Carbon\Carbon::today();
                    $sixDaysLater = $today->copy()->addDays(6);

                    $appointments = collect();

                    if(Auth::check()) {
                        $appointments = Auth::user()
                            ->appointments()
                            ->with(['doctor', 'schedule'])
                            ->whereBetween('appointment_date', [$today->toDateString(), $sixDaysLater->toDateString()])
                            ->orderBy('appointment_date', 'asc')
                            ->get();
                    }

                    // Unique doctors for display
                    $doctorsBooked = $appointments->pluck('doctor')->unique('id');
                @endphp

                <div class="mt-6">
                    <div class="bg-white rounded-2xl shadow-md border-l-4 border-green-500 p-5" id="apointmnets">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">📌 Upcoming Booked Doctors (Next 7 Days)</h3>

                        @if($doctorsBooked->count())
                            <p class="text-sm text-gray-500 mb-3">{{ $appointments->count() }} appointment(s) booked in next 7 days</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                @foreach($doctorsBooked as $doctor)
                                    @php
                                        $doctorAppointments = $appointments->where('doctor_id', $doctor->id);
                                    @endphp
                                    <div class="border p-3 rounded-lg shadow flex flex-col items-center">
                                        <img src="{{ $doctor->photo ? asset('storage/'.$doctor->photo) : 'https://via.placeholder.com/100x100.png?text=Doctor' }}" 
                                             class="w-20 h-20 object-cover rounded-full mb-2">
                                        <p class="font-semibold">{{ $doctor->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $doctor->department->name ?? 'No Department' }}</p>
                                        @if($doctor->phone)
                                            <p class="text-xs text-gray-700">📞 {{ $doctor->phone }}</p>
                                        @endif

                                        {{-- Show all booked days for this doctor --}}
                                        @foreach($doctorAppointments as $appointment)
                                            <p class="text-xs text-gray-400 mt-1">
                                                📅 Booked for: {{ $appointment->schedule->day_of_week ?? \Carbon\Carbon::parse($appointment->appointment_date)->format('l') }} 
                                                ({{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }})
                                            </p>

                                            {{-- ✅ Appointment Status --}}
                                            <p class="text-sm mt-1">
                                                Status: 
                                                @if($appointment->status == 'pending')
                                                    <span class="text-yellow-600 font-semibold">Pending</span>
                                                @elseif($appointment->status == 'approved')
                                                    <span class="text-green-600 font-semibold">Approved</span>
                                                @elseif($appointment->status == 'cancelled')
                                                    <span class="text-red-600 font-semibold">Cancelled</span>
                                                @endif
                                            </p>

                                            {{-- Cancel Booking --}}
                                            <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                                    Cancel Booking
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">You have not booked any doctor today.</p>
                        @endif
                    </div>
                </div>
<br>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-6 text-center border-b-4 border-blue-500 pb-2">
    Departments
</h2>

                <h2 class="text-2xl font-bold mb-4">Click Departments name for book your doctor</h2>
<!-- Department List -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="departments">
    @foreach ($departments as $department)
        <div class="border rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 cursor-pointer department-card"
             data-id="{{ $department->id }}">
            
            @if($department->image)
                <div class="w-full h-32 bg-gray-100 flex items-center justify-center">
                    <img src="{{ asset('storage/'.$department->image) }}" 
                         class="max-h-full max-w-full object-contain">
                </div>
            @else
                <div class="w-full h-32 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-500">No Image</span>
                </div>
            @endif

            <h2 class="text-center text-lg font-semibold py-3 bg-white">{{ $department->name }}</h2>
        </div>
    @endforeach
</div>
                <!-- Doctors List -->
                <div id="doctorsList" class="mt-8 hidden">
                    <h2 class="text-xl font-semibold mb-4">Doctors</h2>
                    <div id="doctorsContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- JS for AJAX doctor + max patient --}}
@verbatim
<script>

function formatTime(timeStr) {    //এই function একটা "HH:MM:SS" টাইপের string নিয়ে, তাকে সুন্দর 12-hour format এ (AM/PM সহ) রিটার্ন করে।
    if (!timeStr) return '';
    const [hour, minute, second] = timeStr.split(':');
    const date = new Date();
    date.setHours(hour, minute, second);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });
}

// কোন day-of-week এর next date বের করার function
function getNextDayOfWeek(dayName, fromDate) {
    const days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
    const dayIndex = days.indexOf(dayName);
    const date = new Date(fromDate);
    date.setDate(date.getDate() + ((7 + dayIndex - date.getDay()) % 7));
    return date.toISOString().slice(0,10); // YYYY-MM-DD
}

document.querySelectorAll('.department-card').forEach(card => {
    card.addEventListener('click', async () => {
        const depId = card.dataset.id;
        try {
            const res = await fetch(`/departments/${depId}/doctors`);
            const doctors = await res.json();
            const container = document.getElementById('doctorsContainer');
            container.innerHTML = '';

            if (!doctors.length) {
                container.innerHTML = `<div class="text-gray-500">No doctors found.</div>`;
                return;
            }

            const today = new Date();

            doctors.forEach(doc => {
                let schedulesHtml = '';
                if (doc.schedules && doc.schedules.length) {
                    schedulesHtml = '<ul class="pl-4 list-disc text-sm">';
                    doc.schedules.forEach(sch => {
                        // schedule day এর next date বের করা
                        const nextDate = getNextDayOfWeek(sch.day_of_week, today);

                        // booked appointments শুধুমাত্র ঐ দিন
                        const bookedCount = (sch.booked_appointments || []).filter(a => a.appointment_date === nextDate).length;
                        const disableBook = bookedCount >= sch.max_patients ? 'disabled' : '';
                        const buttonText = disableBook ? 'Full' : 'Book';

                        schedulesHtml += `
                            <li>
                                ${sch.day_of_week}: ${formatTime(sch.start_time)} - ${formatTime(sch.end_time)} (Max: ${sch.max_patients})
                                <form action="/appointments" method="POST" style="display:inline;" class="appointment-form">
                                    <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').getAttribute('content')}">
                                    <input type="hidden" name="doctor_id" value="${doc.id}">
                                    <input type="hidden" name="schedule_id" value="${sch.id}">
                                    <input type="hidden" name="appointment_date" value="${nextDate}">
                                    <input type="hidden" name="appointment_time" class="appointment-time">
                                    <button type="submit" class="btn btn-success btn-sm" ${disableBook}>${buttonText}</button>
                                </form>
                            </li>
                        `;
                    });
                    schedulesHtml += '</ul>';
                } else {
                    schedulesHtml = '<p class="text-sm text-gray-500">No schedules yet.</p>';
                }

                container.innerHTML += `
                    <div class="border p-4 rounded shadow bg-white text-center">
                        ${doc.photo ? `<img src="/storage/${doc.photo}" alt="${doc.name}" class="w-24 h-24 object-cover rounded-full mx-auto mb-3">`
                            : `<img src="https://via.placeholder.com/100x100.png?text=Doctor" class="w-24 h-24 object-cover rounded-full mx-auto mb-3">`}
                        <p class="text-lg font-bold">${doc.name}</p>
                        <p class="text-sm text-gray-600">${doc.department?.name ?? 'No Department'}</p>
                        ${doc.phone ? `<p class="text-sm text-gray-700">📞 ${doc.phone}</p>` : ''}
                        ${doc.description ? `<p class="text-sm text-gray-500 mt-2">${doc.description}</p>` : ''}
                        <div class="mt-2 text-left">${schedulesHtml}</div>
                    </div>
                `;
            });

            document.getElementById('doctorsList').classList.remove('hidden');
            window.scrollTo({ top: document.getElementById('doctorsList').offsetTop - 50, behavior: 'smooth' });
        } catch (error) {
            console.error("Error fetching doctors:", error);
        }
    });
});

// Appointment time set করার জন্য
document.addEventListener('click', function(e) {
    if (e.target.matches('.appointment-form button')) {
        const form = e.target.closest('.appointment-form');
        const now = new Date();
        const hours = String(now.getHours()).padStart(2,'0');
        const minutes = String(now.getMinutes()).padStart(2,'0');
        const seconds = String(now.getSeconds()).padStart(2,'0');
        form.querySelector('.appointment-time').value = `${hours}:${minutes}:${seconds}`;
    }
});
</script>
@endverbatim
<script>
function toggleSupport() {
    const box = document.getElementById('supportBox');
    box.classList.toggle('hidden');
}
</script>
    
</x-app-layout>
