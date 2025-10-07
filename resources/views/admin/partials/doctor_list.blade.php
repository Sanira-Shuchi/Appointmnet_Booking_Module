<!-- Doctors Section -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
@foreach($doctors as $doc)
    <div class="bg-white shadow rounded p-4 flex flex-col">
        <img src="{{ $doc->photo ? asset('storage/'.$doc->photo) : 'https://via.placeholder.com/100x100.png?text=Doctor' }}" 
             alt="{{ $doc->name }}" class="w-24 h-24 object-cover rounded-full mx-auto mb-3">

        <!-- Edit Doctor Form -->
        <form action="{{ route('admin.doctors.update', $doc->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $doc->name }}">
    <input type="text" name="phone" value="{{ $doc->phone }}">
    <input type="email" name="email" value="{{ $doc->email }}">
    <textarea name="description">{{ $doc->description }}</textarea>
    <input type="text" name="department" value="{{ $doc->department?->name }}">
    <button type="submit" class="px-2 py-1 bg-green-600 text-white rounded text-sm">Update</button>
</form>

        <!-- Delete Doctor Form -->
        <form action="{{ route('admin.doctors.destroy', $doc->id) }}" method="POST" class="mt-2">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-sm" onclick="return confirm('Are you sure to delete this doctor?')">Delete Doctor</button>
        </form>

        <!-- Doctor Schedules -->
        <div class="mt-4 overflow-x-auto">
            <h4 class="font-semibold mb-2">Schedules:</h4>
            <table class="min-w-full border text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-2 py-1">Day</th>
                        <th class="border px-2 py-1">Start Time</th>
                        <th class="border px-2 py-1">End Time</th>
                        <th class="border px-2 py-1">Max Patients</th>
                        <th class="border px-2 py-1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($doc->schedules as $sch)
                        <tr>
                            <td class="border px-2 py-1">
                                <form action="{{ route('admin.schedules.update', $sch->id) }}" method="POST" class="flex gap-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="doctor_id" value="{{ $doc->id }}">
                                    <input type="text" name="day_of_week" value="{{ $sch->day_of_week }}" class="border rounded px-1 w-full">
                            </td>
                            <td class="border px-2 py-1">
                                    <input type="time" name="start_time" value="{{ $sch->start_time }}" class="border rounded px-1 w-full">
                            </td>
                            <td class="border px-2 py-1">
                                    <input type="time" name="end_time" value="{{ $sch->end_time }}" class="border rounded px-1 w-full">
                            </td>
                            <td class="border px-2 py-1">
                                    <input type="number" name="max_patients" value="{{ $sch->max_patients }}" min="1" class="border rounded px-1 w-full text-center">
                            </td>
                            <td class="border px-2 py-1 flex gap-1">
                                <!-- Edit Button -->
                <a href="{{ route('admin.schedules.edit', $sch->id) }}" 
                   class="px-2 py-1 bg-blue-600 text-white rounded text-sm">
                   Edit
                </a>
                                </form>

                                <!-- Delete Schedule Form -->
                                <form action="{{ route('admin.schedules.destroy', $sch->id) }}" method="POST">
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

        <!-- Add New Schedule -->
<div class="mt-4">
    <form action="{{ route('admin.schedules.store') }}" method="POST" class="flex flex-wrap gap-2 items-center">
        @csrf
        <input type="hidden" name="doctor_id" value="{{ $doc->id }}">
        <input type="text" name="day_of_week" placeholder="Monday" class="border rounded w-1/4 px-1">
        <input type="time" name="start_time" class="border rounded w-1/4 px-1">
        <input type="time" name="end_time" class="border rounded w-1/4 px-1">
        <input type="number" name="max_patients" value="10" min="1" class="border rounded w-1/6 px-1">
        <button type="submit" class="px-2 py-1 bg-green-600 text-white rounded text-sm">+ Add New</button>
    </form>
</div>


    </div>
@endforeach
</div>
