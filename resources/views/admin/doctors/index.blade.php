<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Doctors List') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto">
        <div class="bg-white shadow rounded p-6">
            <table class="w-full border-collapse border">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">#</th>
                        <th class="border px-4 py-2">Name</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Department</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($doctors as $doctor)
                        <tr>
                            <td class="border px-4 py-2">{{ $doctor->id }}</td>
                            <td class="border px-4 py-2">{{ $doctor->name }}</td>
                            <td class="border px-4 py-2">{{ $doctor->email }}</td>
                            <td class="border px-4 py-2">
                                {{ $doctor->department ? $doctor->department->name : 'No Department' }}
                            </td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('doctors.edit', $doctor->id) }}" class="text-blue-500">Edit</a>
                                <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 ml-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
