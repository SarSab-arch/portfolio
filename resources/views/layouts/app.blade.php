<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', App\Models\Setting::get('hero_title', 'مطور ويب محترف'))</title>
    
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap');
        
        * {
            font-family: 'Tajawal', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }
        
        .btn-outline {
            border: 2px solid #6366f1;
            color: #6366f1;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        .skill-badge {
            background: white;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .skill-badge:hover {
            border-color: #6366f1;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.15);
        }
        
        .nav-link {
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            right: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .hero-badge {
            background: linear-gradient(135deg, #e0e7ff 0%, #ede9fe 100%);
            color: #5b21b6;
        }
    </style>
</head>
<body class="antialiased">
    
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-black">
                    <span class="gradient-text">
                        <i class="fas fa-code ml-2"></i>
                        {{ App\Models\Setting::get('name', 'مطور ويب') }}
                    </span>
                </div>
                
                <div class="space-x-8 space-x-reverse hidden md:flex items-center">
                    <a href="{{ route('home') }}" class="nav-link text-gray-700 hover:text-indigo-600 transition font-medium py-1">
                        <i class="fas fa-home ml-1"></i> الرئيسية
                    </a>
                    <a href="{{ route('projects') }}" class="nav-link text-gray-700 hover:text-indigo-600 transition font-medium py-1">
                        <i class="fas fa-project-diagram ml-1"></i> المشاريع
                    </a>
                    <a href="{{ route('contact') }}" class="nav-link text-gray-700 hover:text-indigo-600 transition font-medium py-1">
                        <i class="fas fa-envelope ml-1"></i> اتصل بي
                    </a>
                </div>
                
                <button id="menu-btn" class="md:hidden text-gray-700 text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <div id="mobile-menu" class="hidden md:hidden mt-4 space-y-3 pb-3">
                <a href="{{ route('home') }}" class="block text-gray-700 hover:text-indigo-600 transition py-2">
                    <i class="fas fa-home ml-2"></i> الرئيسية
                </a>
                <a href="{{ route('projects') }}" class="block text-gray-700 hover:text-indigo-600 transition py-2">
                    <i class="fas fa-project-diagram ml-2"></i> المشاريع
                </a>
                <a href="{{ route('contact') }}" class="block text-gray-700 hover:text-indigo-600 transition py-2">
                    <i class="fas fa-envelope ml-2"></i> اتصل بي
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="py-12">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-20 py-10">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex justify-center space-x-6 space-x-reverse mb-4">
                <a href="#" class="text-gray-500 hover:text-indigo-600 text-2xl transition">
                    <i class="fab fa-github"></i>
                </a>
                <a href="#" class="text-gray-500 hover:text-indigo-600 text-2xl transition">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="#" class="text-gray-500 hover:text-indigo-600 text-2xl transition">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="text-gray-500 hover:text-indigo-600 text-2xl transition">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
            <p class="text-gray-500 text-sm">
                <i class="far fa-copyright ml-1"></i> {{ date('Y') }} {{ App\Models\Setting::get('name', 'مطور ويب محترف') }}. جميع الحقوق محفوظة
            </p>
        </div>
    </footer>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
        
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        menuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>