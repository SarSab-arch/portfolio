@extends('layouts2.admin')

@section('title', 'إضافة مهارة')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">إضافة مهارة جديدة</h1>
        
        <form method="POST" action="{{ route('skills.store') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">اسم المهارة</label>
                <input type="text" name="name" class="w-full border rounded-lg px-4 py-2" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">المستوى</label>
                <select name="level" class="w-full border rounded-lg px-4 py-2">
                    <option value="مبتدئ">مبتدئ</option>
                    <option value="متوسط">متوسط</option>
                    <option value="متقدم">متقدم</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">الأيقونة (رمز تعبيري)</label>
                <input type="text" name="icon" placeholder="مثال: 🐘" class="w-full border rounded-lg px-4 py-2">
            </div>
            
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">حفظ</button>
            <a href="{{ route('skills.index') }}" class="text-gray-500 mr-4">إلغاء</a>
        </form>
    </div>
</div>
@endsection