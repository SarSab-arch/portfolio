@extends('layouts2.admin')

@section('title', 'الرئيسية')

@section('content')
<div>
    <h1 class="text-3xl font-bold text-gray-800 mb-6">مرحباً بك في لوحة التحكم</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="text-4xl mb-2">💪</div>
            <div class="text-2xl font-bold">{{ \App\Models\Skill::count() }}</div>
            <div class="opacity-90">المهارات المسجلة</div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="text-4xl mb-2">📁</div>
            <div class="text-2xl font-bold">{{ \App\Models\Project::count() }}</div>
            <div class="opacity-90">المشاريع المسجلة</div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="text-4xl mb-2">👤</div>
            <div class="text-2xl font-bold">{{ \App\Models\User::count() }}</div>
            <div class="opacity-90">المستخدمين</div>
        </div>
    </div>
</div>
@endsection