<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Profile
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <p class="mb-2"><span class="font-semibold">Name:</span> {{ $admin->name }}</p>
                <p class="mb-4"><span class="font-semibold">Email:</span> {{ $admin->email }}</p>

                <div class="flex gap-2 mb-4">
                    <!-- Back to Dashboard Button -->
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                        Back to Dashboard
                    </a>

                    <!-- Edit Button -->
                    <a href="{{ route('admin.profile.edit') }}"
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.profile.destroy') }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete your profile?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                            Delete
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
