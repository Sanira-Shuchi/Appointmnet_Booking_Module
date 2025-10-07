<!-- resources/views/about.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Sanira Hospital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <div class="text-2xl font-bold text-indigo-600">Doctor Appointment</div>

            <!-- Menu -->
            <ul class="hidden md:flex space-x-6 font-medium text-gray-700">
                <li><a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Home</a></li>
                <li><a href="{{ route('about') }}" class="text-indigo-600 font-semibold">About Us</a></li>
                <li><a href="#departments" class="hover:text-indigo-600 transition">Departments</a></li>
                <li><a href="#doctors" class="hover:text-indigo-600 transition">Find a Doctor</a></li>
                <li><a href="#book-appointment" class="hover:text-indigo-600 transition">Book Appointment</a></li>
            </ul>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="focus:outline-none">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white px-6 pb-4">
            <ul class="space-y-3 font-medium text-gray-700">
                <li><a href="{{ route('home') }}" class="block hover:text-indigo-600 transition">Home</a></li>
                <li><a href="{{ route('about') }}" class="block text-indigo-600 font-semibold">About Us</a></li>
                <li><a href="#departments" class="block hover:text-indigo-600 transition">Departments</a></li>
                <li><a href="#doctors" class="block hover:text-indigo-600 transition">Find a Doctor</a></li>
                <li><a href="#book-appointment" class="block hover:text-indigo-600 transition">Book Appointment</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    

        <!-- About Section -->
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Welcome to Our Clinic</h3>
            <p class="text-gray-700 leading-relaxed">
                At <span class="font-semibold">Sanira Hospital</span>, we provide high-quality healthcare services to our patients.
                Our dedicated team of doctors and staff work tirelessly to ensure that you receive the best medical care.
            </p>
        </div>

        <!-- Our Departments -->
        <div id="departments" class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Our Departments</h3>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                @foreach(\App\Models\Department::all() as $department)
                    <li>{{ $department->name }}</li>
                @endforeach
            </ul>
        </div>

        <!-- Our Doctors -->
        <div id="doctors" class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Meet Our Doctors</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(\App\Models\Doctor::all() as $doctor)
                    <div class="border rounded-lg p-4 text-center hover:shadow-lg transition">
                        <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}" class="mx-auto w-24 h-24 rounded-full mb-2 object-cover">
                        <h4 class="font-semibold text-gray-800">{{ $doctor->name }}</h4>
                        <p class="text-gray-600 text-sm">{{ $doctor->department?->name ?? 'General' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Book Appointment Section -->
        <div id="book-appointment" class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Book Appointment</h3>
            <p class="text-gray-700">You can book an appointment online via our dashboard.</p>
        </div>

        <!-- Contact Info -->
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Contact Us</h3>
            <p class="text-gray-700">📞 Phone: +880 1234 567890</p>
            <p class="text-gray-700">✉️ Email: info@sanirahospital.com</p>
            <p class="text-gray-700">📍 Address: 123 Main Street, Dhaka, Bangladesh</p>
        </div>

    </div>

    <!-- Mobile Menu Toggle Script -->
    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

</body>
</html>
