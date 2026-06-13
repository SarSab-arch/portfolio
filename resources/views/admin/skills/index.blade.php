@extends('layouts2.admin')

@section('title', 'المهارات')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">المهارات</h1>
            <a href="{{ route('skills.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">إضافة مهارة جديدة</a>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">{{ session('success') }}</div>
        @endif
        
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-right py-2">الاسم</th>
                    <th class="text-right py-2">المستوى</th>
                    <th class="text-right py-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($skills as $skill)
                <tr class="border-b">
                    <td class="py-2">{{ $skill->name }}</td>
                    <td class="py-2">{{ $skill->level }}</td>
                    <td class="py-2">
                        <a href="{{ route('skills.edit', $skill) }}" class="text-blue-600 hover:underline">تعديل</a>
                        <form action="{{ route('skills.destroy', $skill) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline ml-3" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection