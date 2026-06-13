<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap');
        * {
            font-family: 'Tajawal', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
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
        .input-field {
            transition: all 0.3s ease;
        }
        .input-field:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md border border-gray-100" data-aos="fade-up">
            
            <!-- شعار أو أيقونة -->
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-laptop-code text-3xl gradient-text"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">مرحباً بعودتك</h1>
                <p class="text-gray-500 text-sm mt-1">سجل الدخول إلى لوحة التحكم</p>
            </div>
            
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 p-3 rounded-xl mb-6 text-sm">
                    <i class="fas fa-exclamation-circle ml-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-5">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-envelope ml-1 text-indigo-500 text-sm"></i>
                        البريد الإلكتروني
                    </label>
                    <input type="email" name="email" 
                        class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-purple-400 transition"
                        placeholder="admin@example.com"
                        required>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-lock ml-1 text-indigo-500 text-sm"></i>
                        كلمة المرور
                    </label>
                    <input type="password" name="password" 
                        class="input-field w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-purple-400 transition"
                        placeholder="********"
                        required>
                </div>
                
                <button type="submit" class="btn-primary text-white w-full py-3 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i>
                    دخول
                </button>
            </form>
            
            <!-- رابط العودة إلى الموقع -->
            <div class="text-center mt-6">
                <a href="{{ url('/') }}" class="text-gray-400 hover:text-indigo-500 text-sm transition">
                    <i class="fas fa-arrow-right ml-1"></i>
                    العودة إلى الموقع الرئيسي
                </a>
            </div>
        </div>
    </div>
    
    <!-- AOS Animation (اختياري للحركة) -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>