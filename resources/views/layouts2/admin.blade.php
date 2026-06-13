<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') - Admin</title>
    
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            font-family: 'Tajawal', system-ui, sans-serif;
            background: #f3f4f6;
        }
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
        
        .sidebar-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateX(-5px);
        }
        .sidebar-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>
    <div class="flex min-h-screen">
        
        <!-- Sidebar -->
        <aside class="w-72 bg-white shadow-xl fixed h-full overflow-y-auto">
            <div class="p-6 border-b">
                <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                    لوحة التحكم
                </h1>
                <p class="text-sm text-gray-500 mt-1">مرحباً {{ auth()->user()->name ?? 'Admin' }}</p>
            </div>
            
            <nav class="p-4">
                <div class="mb-6">
                    <div class="text-xs text-gray-400 uppercase mb-3 px-4">الرئيسية</div>
                    <a href="{{ url('/') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg transition-all duration-300">
                        <span class="text-xl">🏠</span>
                        <span>الموقع العام</span>
                    </a>
                    <a href="{{ route('admin.settings') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg transition-all duration-300 mt-1">
                        <span class="text-xl">⚙️</span>
                        <span>الإعدادات العامة</span>
                    </a>
                </div>
                
                <div class="mb-6">
                    <div class="text-xs text-gray-400 uppercase mb-3 px-4">المحتوى</div>
                    <a href="{{ route('skills.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg transition-all duration-300">
                        <span class="text-xl">💪</span>
                        <span>المهارات</span>
                    </a>
                    <a href="{{ route('projects.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg transition-all duration-300 mt-1">
                        <span class="text-xl">📁</span>
                        <span>المشاريع</span>
                    </a>
                </div>
            </nav>
            <a href="{{ route('admin.messages.index') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 text-gray-700 rounded-lg transition-all duration-300">
    <span class="text-xl">📩</span>
    <span>الرسائل</span>
    @php $unreadCount = App\Models\Message::where('is_read', false)->count(); @endphp
    @if($unreadCount > 0)
        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full mr-auto">{{ $unreadCount }}</span>
    @endif
</a>
            <div class="absolute bottom-0 w-72 p-4 border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-all duration-300 w-full">
                        <span class="text-xl">🚪</span>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 mr-72">
            <div class="p-8">
                @yield('content')
            </div>
        </main>
        
    </div>
</body>
</html>