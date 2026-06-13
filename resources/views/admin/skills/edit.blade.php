@extends('layouts2.admin')

@section('title', 'تعديل مهارة')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">تعديل المهارة</h1>
        
        <form method="POST" action="{{ route('skills.update', $skill) }}">
            @csrf @method('PUT')
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">اسم المهارة</label>
                <input type="text" name="name" value="{{ $skill->name }}" class="w-full border rounded-lg px-4 py-2" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">المستوى</label>
                <select name="level" class="w-full border rounded-lg px-4 py-2">
                    <option value="مبتدئ" @selected($skill->level == 'مبتدئ')>مبتدئ</option>
                    <option value="متوسط" @selected($skill->level == 'متوسط')>متوسط</option>
                    <option value="متقدم" @selected($skill->level == 'متقدم')>متقدم</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">الأيقونة</label>
                <input type="text" name="icon" value="{{ $skill->icon }}" class="w-full border rounded-lg px-4 py-2">
            </div>
            
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">تحديث</button>
            <a href="{{ route('skills.index') }}" class="text-gray-500 mr-4">إلغاء</a>
        </form>
    </div>
</div>
@endsection