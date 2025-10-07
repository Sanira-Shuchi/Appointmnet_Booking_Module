@foreach($doctors as $doc)
    <div class="border p-4 mb-4 rounded bg-white shadow">
        <p class="font-bold text-lg">{{ $doc->name }}</p>

        {{-- Existing Schedules --}}
        <div class="mt-2">
            <h4 class="font-semibold">Schedules:</h4>
            <ul class="list-disc pl-5">
                @forelse($doc->schedules as $sch)
                    <li class="mb-2">
                        <div class="flex justify-between items-center">
                            <span>
                                {{ $sch->day_of_week }}: {{ $sch->start_time }} - {{ $sch->end_time }}
                                (Max: {{ $sch->max_patients }})
                            </span>
                            <span>
                                <a href="#" class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded text-sm">
                                    Edit
                                </a>
                                <form action="{{ route('admin.schedules.destroy', $sch->id) }}" 
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="px-2 py-1 bg-red-600 text-white rounded text-sm"
                                        onclick="return confirm('Delete this schedule?')">
                                        Delete
                                    </button>
                                </form>
                            </span>
                        </div>

                        {{-- Hidden Edit Form --}}
                        <form action="{{ route('admin.schedules.update', $sch->id) }}" 
                              method="POST" class="edit-form hidden mt-2 p-2 border rounded bg-gray-50">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="doctor_id" value="{{ $doc->id }}">

                            <div class="grid grid-cols-4 gap-2">
                                <input type="text" name="day_of_week" value="{{ $sch->day_of_week }}" class="border rounded p-1">
                                <input type="time" name="start_time" value="{{ $sch->start_time }}" class="border rounded p-1">
                                <input type="time" name="end_time" value="{{ $sch->end_time }}" class="border rounded p-1">
                                <input type="number" name="max_patients" value="{{ $sch->max_patients }}" class="border rounded p-1">
                            </div>
                            <button type="submit" class="mt-2 px-3 py-1 bg-green-600 text-white rounded">
                                Save
                            </button>
                        </form>
                    </li>
                @empty
                    <li class="text-gray-500">No schedules</li>
                @endforelse
            </ul>
        </div>

        {{-- Add Schedule Form --}}
        <div class="mt-4">
            <form action="{{ route('admin.schedules.store') }}" method="POST" class="space-y-2">
                @csrf
                <input type="hidden" name="doctor_id" value="{{ $doc->id }}">

                <div class="grid grid-cols-4 gap-2">
                    <input type="text" name="day_of_week" placeholder="Monday" class="border rounded p-1">
                    <input type="time" name="start_time" class="border rounded p-1">
                    <input type="time" name="end_time" class="border rounded p-1">
                    <input type="number" name="max_patients" value="10" class="border rounded p-1">
                </div>
                <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">
                    + Add Schedule
                </button>
            </form>
        </div>
    </div>
@endforeach
