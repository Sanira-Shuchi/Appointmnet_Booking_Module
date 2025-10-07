<h2>{{ $department->name }} Doctors</h2>

@foreach($doctors as $doctor)
    <div>
        <h3>{{ $doctor->name }}</h3>
        <p>{{ $doctor->email }}</p>
        <a href="{{ route('appointments.book', $doctor->id) }}">Book Appointment</a>
    </div>
@endforeach
