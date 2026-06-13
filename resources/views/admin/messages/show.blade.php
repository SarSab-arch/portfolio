@extends('layouts2.admin')

@section('title', 'عرض الرسالة')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">تفاصيل الرسالة</h1>
        <a href="{{ route('admin.messages.index') }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
    </div>
    
    <div class="border-b pb-4 mb-4">
        <p class="text-gray-600"><strong>الاسم:</strong> {{ $message->name }}</p>
        <p class="text-gray-600 mt-2"><strong>البريد الإلكتروني:</strong> {{ $message->email }}</p>
        <p class="text-gray-600 mt-2"><strong>تاريخ الإرسال:</strong> {{ $message->created_at->format('Y-m-d H:i') }}</p>
    </div>
    
    <div class="mb-6">
        <h3 class="font-bold text-lg mb-2">الرسالة:</h3>
        <p class="text-gray-700 leading-relaxed">{{ $message->message }}</p>
    </div>
    
    <div class="flex gap-3">
        <a href="mailto:{{ $message->email }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            الرد على البريد
        </a>
        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">حذف الرسالة</button>
        </form>
    </div>
</div>
@endsection