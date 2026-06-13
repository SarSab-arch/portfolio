@extends('layouts2.admin')

@section('title', 'المشاريع')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">المشاريع</h1>
            <a href="{{ route('projects.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">إضافة مشروع جديد</a>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">{{ session('success') }}</div>
        @endif
        
        @if($projects->isEmpty())
            <div class="text-center py-8 text-gray-500">
                لا توجد مشاريع حالياً. اضغط على "إضافة مشروع جديد" لإضافة أول مشروع.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-right py-2">#</th>
                            <th class="text-right py-2">اسم المشروع</th>
                            <th class="text-right py-2">التقنيات</th>
                            <th class="text-right py-2">الحالة</th>
                            <th class="text-right py-2">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                        <tr class="border-b">
                            <td class="py-2">{{ $loop->iteration }}</td>
                            <td class="py-2">{{ $project->title }}</td>
                            <td class="py-2">{{ $project->technologies }}</td>
                            <td class="py-2">
                                @if($project->is_active)
                                    <span class="text-green-600">نشط</span>
                                @else
                                    <span class="text-red-600">غير نشط</span>
                                @endif
                            </td>
                            <td class="py-2">
                                <a href="{{ route('projects.edit', $project) }}" class="text-blue-600 hover:underline">تعديل</a>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline mr-3" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                                </form>
                             </td>
                         </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection