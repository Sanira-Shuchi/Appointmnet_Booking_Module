<x-app-layout>
    <div class="max-w-2xl mx-auto bg-white p-6 shadow rounded">
        <h2 class="text-lg font-bold mb-4">Edit Doctor</h2>

        <form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium">Doctor Name</label>
                <input type="text" name="name" value="{{ $doctor->name }}" class="w-full border-gray-300 rounded">
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ $doctor->email }}" class="w-full border-gray-300 rounded">
            </div>

            {{-- Phone --}}
            <div class="mb-4">
                <label class="block text-sm font-medium">Phone</label>
                <input type="text" name="phone" value="{{ $doctor->phone }}" class="w-full border-gray-300 rounded">
            </div>

            {{-- Department --}}
            <div class="mb-4">
                <label class="block text-sm font-medium">Department</label>
                <select name="department_id" class="w-full border-gray-300 rounded">
                    @foreach($departments as $dep)
                        <option value="{{ $dep->id }}" {{ $doctor->department_id == $dep->id ? 'selected' : '' }}>
                            {{ $dep->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" rows="3" class="w-full border-gray-300 rounded">{{ $doctor->description }}</textarea>
            </div>

            {{-- Photo --}}
            <div class="mb-4">
                <label class="block text-sm font-medium">Photo</label>
                <input type="file" name="photo" class="w-full">
                @if($doctor->photo)
                    <img src="{{ asset('storage/' . $doctor->photo) }}" class="mt-2 w-24 h-24 rounded object-cover">
                @endif
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm font-medium">Password</label>
                <input type="password" name="password" placeholder="Leave blank to keep old password" class="w-full border-gray-300 rounded">
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                Update Doctor
            </button>
        </form>
    </div>
</x-app-layout>

