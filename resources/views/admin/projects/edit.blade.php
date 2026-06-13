@extends('layouts2.admin')

@section('title', 'تعديل مشروع')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">تعديل المشروع</h1>
        
        <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">اسم المشروع</label>
                <input type="text" name="title" value="{{ $project->title }}" class="w-full border rounded-lg px-4 py-2" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">التقنيات المستخدمة</label>
                <input type="text" name="technologies" value="{{ $project->technologies }}" class="w-full border rounded-lg px-4 py-2" required>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">وصف المشروع</label>
                <textarea name="description" rows="5" class="w-full border rounded-lg px-4 py-2" required>{{ $project->description }}</textarea>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">ملخص المشروع (للظهور في البطاقة)</label>
                <textarea name="summary" rows="2" class="w-full border rounded-lg px-4 py-2" placeholder="اكتب ملخصاً قصيراً للمشروع يظهر في البطاقة الرئيسية...">{{ old('summary', $project->summary) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">يظهر هذا الملخص في صفحة المشاريع الرئيسية. يفضل ألا يزيد عن 150 حرفاً</p>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">رابط المشروع (اختياري)</label>
                <input type="url" name="github_link" value="{{ $project->github_link }}" class="w-full border rounded-lg px-4 py-2">
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">الصورة الرئيسية للمشروع</label>
                @if($project->image_url)
                <div class="mb-2">
                    <img src="{{ asset($project->image_url) }}" class="h-32 w-auto object-cover rounded-lg">
                    <p class="text-sm text-gray-500 mt-1">الصورة الحالية</p>
                </div>
                @endif
                <input type="file" name="image" class="w-full border rounded-lg px-4 py-2" accept="image/*">
                <p class="text-sm text-gray-500 mt-1">اتركه فارغاً إذا لم ترد تغيير الصورة</p>
            </div>
            
            <!-- الصور الإضافية الحالية -->
            @if($project->images->count() > 0)
            <div class="mb-4">
                <label class="block font-semibold mb-2">الصور الإضافية الحالية</label>
                <div class="grid grid-cols-4 gap-3">
                    @foreach($project->images as $image)
                    <div class="relative group">
                        <img src="{{ asset($image->image_path) }}" class="w-full h-24 object-cover rounded-lg border">
                        <button type="button" 
                                onclick="deleteImage({{ $image->id }})" 
                                class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 text-sm hidden group-hover:flex items-center justify-center">
                            ×
                        </button>
                    </div>
                    @endforeach
                </div>
                <p class="text-sm text-gray-500 mt-2">يمكنك حذف أي صورة بالمرور عليها والضغط على ×</p>
            </div>
            @endif
            
            <!-- إضافة صور إضافية جديدة -->
            <div class="mb-4 border-t pt-4">
                <label class="block font-semibold mb-2">إضافة صور إضافية جديدة</label>
                <input type="file" name="additional_images[]" multiple accept="image/*" class="w-full border rounded-lg px-4 py-2">
                <p class="text-sm text-gray-500 mt-1">يمكنك اختيار عدة صور جديدة (الصور القديمة ستبقى)</p>
            </div>
            
            <div class="mb-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" @checked($project->is_active)>
                    <span class="font-semibold">فعال (ظاهر في الموقع)</span>
                </label>
            </div>
            
            <div class="mb-4">
                <label class="block font-semibold mb-1">ترتيب الظهور</label>
                <input type="number" name="order" value="{{ $project->order }}" class="w-full border rounded-lg px-4 py-2">
            </div>
            
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">تحديث</button>
            <a href="{{ route('projects.index') }}" class="text-gray-500 mr-4">إلغاء</a>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function deleteImage(imageId) {
    if(confirm('هل أنت متأكد من حذف هذه الصورة؟')) {
        fetch('/admin/projects/image/' + imageId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload();
            }
        });
    }
}
</script>
@endsection