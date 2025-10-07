<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Departments & Doctors') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto">
        @foreach($departments as $department)
            <div class="bg-white shadow rounded p-6 mb-6">
                <h3 class="text-lg font-bold mb-4">{{ $department->name }}</h3>

                @if($department->doctors->count())
                    <ul class="list-disc pl-6">
                        @foreach($department->doctors as $doctor)
                            <li>{{ $doctor->name }} ({{ $doctor->email }})</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500">No doctors in this department.</p>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>

