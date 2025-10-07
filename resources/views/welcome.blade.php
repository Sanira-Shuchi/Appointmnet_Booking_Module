<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero {
            width: 100%;
            height: 400px;
            overflow: hidden;
            position: relative;
        }
        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Topbar -->
    <div class="bg-[#004466] text-white text-sm flex flex-col sm:flex-row justify-between px-4 py-2">
        <div>📞 Call Us: 987987987 | 🚑 Emergency Care: 9887987987</div>
        <div class="flex gap-4 mt-2 sm:mt-0">
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="hover:text-gray-200">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="hover:text-gray-200">Register</a>
                @endif
            @endif
        </div>
    </div>

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto flex justify-between items-center px-4 py-3">
            <div class="text-xl font-bold text-[#004466]">Doctor Appointment</div>
            <ul class="hidden md:flex gap-6 font-semibold">
                
                <li><a href="{{ route('about') }}" class="hover:text-[#004466]">About Us</a></li>
                <li><a href="#departments" class="hover:text-[#004466]">Departments</a></li>
                <li><a href="#doctors" class="hover:text-[#004466]">Find a Doctor</a></li>
                <li><a href="#doctors" class="hover:text-[#004466]">Book Appointment</a></li>
                <li>
                    <button id="manual-appointment-btn"
                        class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-red-600 transition">
                        Manual Appointment
                    </button>
                </li>
            </ul>
            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="menu-btn" class="text-2xl">&#9776;</button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <ul id="mobile-menu" class="hidden flex-col px-4 pb-4 md:hidden font-semibold bg-gray-100">
            <li><a href="#" class="block py-2 hover:text-[#004466]">Home</a></li>
            <li><a href="{{ route('about') }}" class="block py-2 hover:text-[#004466]">About Us</a></li>
            <li><a href="#departments" class="block py-2 hover:text-[#004466]">Departments</a></li>
            <li><a href="#doctors" class="block py-2 hover:text-[#004466]">Find a Doctor</a></li>
            <li><a href="#doctors" class="block py-2 hover:text-[#004466]">Book Appointment</a></li>
            <li>
                <button id="manual-appointment-btn-mobile"
                    class="w-full py-2 bg-green-500 text-white rounded-md hover:bg-red-600 transition">
                    Manual Appointment
                </button>
            </li>
        </ul>
    </nav>

    <!-- Manual Appointment Box -->
    <div id="manual-appointment-box" class="max-w-7xl mx-auto px-6 mt-6 hidden">
        <div class="bg-white shadow-md rounded-lg p-6 border-l-4 border-red-500">
            <h3 class="text-xl font-bold text-gray-800 mb-3">Emergency Manual Appointment</h3>
            <p class="text-gray-700 mb-2">If you need an urgent appointment, please contact us directly:</p>
            <p class="text-gray-700">📞 Phone: +880 1234 567890</p>
            <p class="text-gray-700">✉️ Email: emergency@sanirahospital.com</p>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <img src="{{ asset('images/heros1.jfif') }}" alt="Doctors">
    </div>

    <!-- Doctors Section -->
    <div id="doctors" class="container mx-auto my-12 px-4">
        <h2 class="text-3xl font-bold text-center mb-8 text-[#004466]">Our Doctors</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($doctors as $doctor)
                <div class="border rounded-lg shadow-lg p-6 flex flex-col items-center bg-white hover:shadow-xl transition">
                    <img src="{{ $doctor->photo ? asset('storage/'.$doctor->photo) : 'https://via.placeholder.com/150x150?text=Doctor' }}" 
                         alt="{{ $doctor->name }}" class="w-32 h-32 object-cover rounded-full mb-4 border">
                    <h3 class="text-lg font-semibold">{{ $doctor->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $doctor->department->name ?? 'No Department' }}</p>
                    @if($doctor->phone)
                        <p class="text-sm text-gray-700">📞 {{ $doctor->phone }}</p>
                    @endif
                    @if($doctor->description)
                        <p class="text-sm text-gray-500 mt-2 text-center">{{ $doctor->description }}</p>
                    @endif

                    <!-- Buttons -->
                    <div class="mt-4 w-full flex flex-col items-center">
                        @if(!Auth::check())
                            <p class="text-center text-sm font-semibold mb-2 text-gray-600">To book an appointment:</p>
                            <div class="flex gap-4">
                                <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Login</a>
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Register</a>
                            </div>
                        @else
                            <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Go to Dashboard</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#004466] text-white mt-12">
        <div class="container mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h4 class="font-bold text-lg mb-3">Doctor Appointment</h4>
                <p class="text-sm text-gray-200">Your trusted healthcare partner. Book appointments easily and connect with experienced doctors.</p>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-3">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:underline">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:underline">About Us</a></li>
                    <li><a href="#departments" class="hover:underline">Departments</a></li>
                    <li><a href="#doctors" class="hover:underline">Find a Doctor</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-3">Contact</h4>
                <p class="text-sm">📞 +880 1234 567890</p>
                <p class="text-sm">✉️ info@sanirahospital.com</p>
                <p class="text-sm">🏥 Dhaka, Bangladesh</p>
            </div>
        </div>
        <div class="bg-[#00334d] text-center py-3 text-sm">
            &copy; {{ date('Y') }} Sanira Hospital. All rights reserved.
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        const btn = document.getElementById('manual-appointment-btn');
        const btnMobile = document.getElementById('manual-appointment-btn-mobile');
        const box = document.getElementById('manual-appointment-box');
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if(btn){
            btn.addEventListener('click', () => {
                box.classList.toggle('hidden');
                box.scrollIntoView({behavior: 'smooth'});
            });
        }

        if(btnMobile){
            btnMobile.addEventListener('click', () => {
                box.classList.toggle('hidden');
                box.scrollIntoView({behavior: 'smooth'});
            });
        }

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>
</html>
