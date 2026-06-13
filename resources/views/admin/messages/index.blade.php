@extends('layouts2.admin')

@section('title', 'الرسائل')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <h1 class="text-2xl font-bold mb-6">الرسائل الواردة</h1>
    
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-right py-3">#</th>
                    <th class="text-right py-3">الاسم</th>
                    <th class="text-right py-3">البريد الإلكتروني</th>
                    <th class="text-right py-3">الرسالة</th>
                    <th class="text-right py-3">الحالة</th>
                    <th class="text-right py-3">التاريخ</th>
                    <th class="text-right py-3">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                <tr class="border-b">
                    <td class="py-3">{{ $loop->iteration }}</td>
                    <td class="py-3">{{ $message->name }}</td>
                    <td class="py-3">{{ $message->email }}</td>
                    <td class="py-3">{{ Str::limit($message->message, 50) }}</td>
                    <td class="py-3">
                        @if($message->is_read)
                            <span class="text-green-600">مقروءة</span>
                        @else
                            <span class="text-red-600">غير مقروءة</span>
                        @endif
                    </td>
                    <td class="py-3">{{ $message->created_at->diffForHumans() }}</td>
                    <td class="py-3">
                        <a href="{{ route('admin.messages.show', $message->id) }}" class="text-blue-600 hover:underline">عرض</a>
                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline mr-2" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-500">لا توجد رسائل حتى الآن</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection