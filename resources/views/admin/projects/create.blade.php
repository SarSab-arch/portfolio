@extends('layouts2.admin')

@section('title', 'إضافة مشروع جديد')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">إضافة مشروع جديد</h1>
        
        <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">اسم المشروع</label>
                <input type="text" name="title" class="w-full border rounded-lg px-4 py-2" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">التقنيات المستخدمة</label>
                <input type="text" name="technologies" placeholder="مثال: Laravel, PHP, MySQL, TailwindCSS" class="w-full border rounded-lg px-4 py-2" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">وصف المشروع</label>
                <textarea name="description" rows="5" class="w-full border rounded-lg px-4 py-2" required></textarea>
            </div>
            <div class="mb-4">
    <label class="block font-semibold mb-1">ملخص المشروع (للظهور في البطاقة)</label>
    <textarea name="summary" rows="2" class="w-full border rounded-lg px-4 py-2" placeholder="اكتب ملخصاً قصيراً للمشروع يظهر في البطاقة الرئيسية..."></textarea>
    <p class="text-sm text-gray-500 mt-1">يظهر هذا الملخص في صفحة المشاريع الرئيسية. يفضل ألا يزيد عن 150 حرفاً</p>
</div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">رابط GitHub (اختياري)</label>
                <input type="url" name="github_link" class="w-full border rounded-lg px-4 py-2">
            </div>
            
        <div class="mb-4">
    <label class="block font-semibold mb-1">صورة المشروع</label>
    <input type="file" name="image" class="w-full border rounded-lg px-4 py-2" accept="image/*">
    <p class="text-sm text-gray-500 mt-1">الصيغ المدعومة: jpg, png, jpeg, gif (الحد الأقصى 2 ميجابايت)</p>
</div>
<div class="mb-4 border-t pt-4">
    <label class="block font-semibold mb-2">صور إضافية للمشروع</label>
    <input type="file" name="additional_images[]" multiple accept="image/*" class="w-full border rounded-lg px-4 py-2">
    <p class="text-sm text-gray-500 mt-1">يمكنك اختيار عدة صور للمشروع (ستظهر في صفحة التفاصيل)</p>
</div>
            <div class="mb-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span class="font-semibold">فعال (ظاهر في الموقع)</span>
                </label>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">ترتيب الظهور</label>
                <input type="number" name="order" value="0" class="w-full border rounded-lg px-4 py-2">
            </div>
            
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">حفظ</button>
            <a href="{{ route('projects.index') }}" class="text-gray-500 mr-4">إلغاء</a>
        </form>
    </div>
</div>
@endsection