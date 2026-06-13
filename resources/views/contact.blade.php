@extends('layouts.app')

@section('title', 'اتصل بي')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8" data-aos="fade-up">
        <div class="text-center mb-8">
            <div class="gradient-bg w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-envelope-open-text text-2xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">تواصل معي</h1>
            <p class="text-gray-500">سأكون سعيداً بالرد على استفساراتك خلال 24 ساعة</p>
        </div>
        
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6 text-center">
            <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
        </div>
        @endif
        
        <form action="{{ route('contact.send') }}" method="POST" data-aos="fade-up" data-aos-delay="200">
            @csrf
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user ml-1 text-indigo-500"></i> الاسم
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('name') border-red-500 @enderror">
                    @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-envelope ml-1 text-indigo-500"></i> البريد الإلكتروني
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('email') border-red-500 @enderror">
                    @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-comment ml-1 text-indigo-500"></i> الرسالة
                </label>
                <textarea name="message" rows="5" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                @error('message')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <button type="submit" class="btn-primary text-white px-8 py-3 rounded-xl font-bold w-full transition-all duration-300 flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane"></i> إرسال الرسالة
            </button>
        </form>
    </div>
    
    <!-- Contact Info - بيانات ديناميكية من قاعدة البيانات -->
    <div class="grid md:grid-cols-3 gap-6 mt-8" data-aos="fade-up" data-aos-delay="300">
        <div class="bg-white rounded-xl p-5 text-center border border-gray-100 shadow-sm">
            <i class="fas fa-envelope text-2xl text-indigo-500 mb-2"></i>
            <p class="text-gray-600 text-sm">البريد الإلكتروني</p>
            <p class="text-gray-800 font-medium">{{ App\Models\Setting::get('contact_email', 'hello@example.com') }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 text-center border border-gray-100 shadow-sm">
            <i class="fab fa-whatsapp text-2xl text-green-500 mb-2"></i>
            <p class="text-gray-600 text-sm">واتساب</p>
            <p class="text-gray-800 font-medium">{{ App\Models\Setting::get('contact_whatsapp', '+966 50 000 0000') }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 text-center border border-gray-100 shadow-sm">
            <i class="fas fa-clock text-2xl text-indigo-500 mb-2"></i>
            <p class="text-gray-600 text-sm">ساعات العمل</p>
            <p class="text-gray-800 font-medium">{{ App\Models\Setting::get('contact_hours', 'السبت - الخميس') }}</p>
        </div>
    </div>
</div>
@endsection