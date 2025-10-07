<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Department') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-8 bg-white p-6 shadow rounded">
        <h3 class="text-lg font-bold mb-4">Edit Department</h3>

        <form action="{{ route('departments.update', $department->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
                <input type="text" name="name" value="{{ $department->name }}" 
                       class="w-full border-gray-300 rounded shadow-sm" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                <input type="file" name="image" class="w-full border-gray-300 rounded shadow-sm">
                @if($department->image)
                    <p class="mt-2">
                        <img src="{{ asset('uploads/departments/'.$department->image) }}" width="100">
                    </p>
                @endif
            </div>

            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded shadow hover:bg-green-700">
                Update Department
            </button>
        </form>
    </div>
</x-app-layout>
