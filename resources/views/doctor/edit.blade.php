<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Profile') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                
                {{-- Success Message --}}
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('doctor.update') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Name --}}
                    <div class="mb-4">
                        <label class="block font-medium">Name</label>
                        <input type="text" name="name" value="{{ old('name', $doctor->name) }}" 
                               class="w-full border rounded p-2">
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="block font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email', $doctor->email) }}" 
                               class="w-full border rounded p-2">
                    </div>

                    {{-- Department --}}
                    <div class="mb-4">
                        <label class="block font-medium">Department</label>
                        <select name="department_id" class="w-full border rounded p-2">
                            <option value="">-- Select Department --</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" 
                                    {{ $doctor->department_id == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Phone --}}
                    <div class="mb-4">
                        <label class="block font-medium">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $doctor->phone) }}" 
                               class="w-full border rounded p-2">
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="block font-medium">Description</label>
                        <textarea name="description" class="w-full border rounded p-2">{{ old('description', $doctor->description) }}</textarea>
                    </div>

                    {{-- Photo --}}
                    <div class="mb-4">
                        <label class="block font-medium">Profile Photo</label>
                        <input type="file" name="photo" class="w-full">
                        @if($doctor->photo)
                            <img src="{{ asset('storage/'.$doctor->photo) }}" class="w-24 mt-2 rounded border">
                        @endif
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <label class="block font-medium">Password (leave blank to keep current)</label>
                        <input type="password" name="password" class="w-full border rounded p-2">
                    </div>

                    {{-- Submit --}}
                    <div class="flex gap-4">
                        <button type="submit" 
                                class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                            Update Profile
                        </button>

                        <a href="{{ route('doctor.dashboard') }}" 
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
