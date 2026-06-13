

@extends('layouts2.admin')

@section('title', 'إعدادات الموقع')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">إعدادات الموقع</h1>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">{{ session('success') }}</div>
        @endif
        
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block font-semibold mb-1">الاسم الظاهر في الصفحة</label>
                    <input type="text" name="settings[name]" value="{{ $settingsMap['name'] ?? 'مطور ويب محترف' }}" class="w-full border rounded-lg px-4 py-2">
                </div>
                
                <div>
                    <label class="block font-semibold mb-1">العنوان الرئيسي (Hero Title)</label>
                    <input type="text" name="settings[hero_title]" value="{{ $settingsMap['hero_title'] ?? 'مطور ويب محترف' }}" class="w-full border rounded-lg px-4 py-2">
                </div>
                
                <div>
                    <label class="block font-semibold mb-1">النص التعريفي</label>
                    <textarea name="settings[hero_description]" rows="3" class="w-full border rounded-lg px-4 py-2">{{ $settingsMap['hero_description'] ?? 'متخصص في بناء المواقع والتطبيقات باستخدام Laravel و PHP' }}</textarea>
                </div>
            </div>
            <div class="border-t pt-4 mt-4">
    <h3 class="font-bold text-lg mb-4">إحصائيات الصفحة الرئيسية</h3>
    
    <div class="grid grid-cols-3 gap-4">
        <div>
            <label class="block font-semibold mb-1">عدد المشاريع</label>
            <input type="number" name="settings[projects_count]" value="{{ $settingsMap['projects_count'] ?? '5' }}" class="w-full border rounded-lg px-4 py-2">
        </div>
        
        <div>
            <label class="block font-semibold mb-1">عدد العملاء</label>
            <input type="number" name="settings[clients_count]" value="{{ $settingsMap['clients_count'] ?? '10' }}" class="w-full border rounded-lg px-4 py-2">
        </div>
        
        <div>
            <label class="block font-semibold mb-1">سنوات الخبرة</label>
            <input type="number" name="settings[experience_years]" value="{{ $settingsMap['experience_years'] ?? '2' }}" class="w-full border rounded-lg px-4 py-2">
        </div>
    </div>
    <div class="border-t pt-4 mt-4">
    <h3 class="font-bold text-lg mb-4">معلومات التواصل</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-semibold mb-1">البريد الإلكتروني</label>
            <input type="email" name="settings[contact_email]" value="{{ $settingsMap['contact_email'] ?? 'your_email@example.com' }}" class="w-full border rounded-lg px-4 py-2">
        </div>
        
        <div>
            <label class="block font-semibold mb-1">رقم واتساب</label>
            <input type="text" name="settings[contact_whatsapp]" value="{{ $settingsMap['contact_whatsapp'] ?? '+966 50 000 0000' }}" class="w-full border rounded-lg px-4 py-2">
        </div>
        
        <div>
            <label class="block font-semibold mb-1">ساعات العمل</label>
            <input type="text" name="settings[contact_hours]" value="{{ $settingsMap['contact_hours'] ?? 'السبت - الخميس' }}" class="w-full border rounded-lg px-4 py-2">
        </div>
    </div>
</div>
</div>
            <button type="submit" class="mt-6 bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">حفظ الإعدادات</button>
        </form>
    </div>
</div>
@endsection