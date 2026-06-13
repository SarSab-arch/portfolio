@extends('layouts.app')

@section('title', App\Models\Setting::get('hero_title', 'الرئيسية'))

@section('content')
<div class="max-w-7xl mx-auto px-4">
    
    <!-- Hero Section -->
    <div class="min-h-[85vh] flex items-center justify-center text-center" data-aos="fade-up">
        <div class="max-w-4xl mx-auto">
            <div class="inline-block hero-badge rounded-full px-4 py-2 text-sm font-semibold mb-6">
                <i class="fas fa-terminal ml-2"></i> مرحباً! أنا مطور ويب
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-gray-900 mb-6 leading-tight">
                {{ App\Models\Setting::get('hero_title', 'مطور ويب محترف') }}
            </h1>
            <p class="text-xl text-gray-600 mb-8 leading-relaxed max-w-2xl mx-auto">
                {{ App\Models\Setting::get('hero_description', 'متخصص في بناء المواقع والتطبيقات باستخدام Laravel و PHP') }}
            </p>
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="{{ route('projects') }}" class="btn-primary text-white px-8 py-3 rounded-full font-bold inline-flex items-center gap-2">
                    <i class="fas fa-briefcase"></i> استعرض أعمالي
                </a>
                <a href="{{ route('contact') }}" class="btn-outline px-8 py-3 rounded-full font-bold inline-flex items-center gap-2">
                    <i class="fas fa-comment"></i> تواصل معي
                </a>
            </div>
            
            <div class="mt-16 flex justify-center gap-12 text-gray-500">
                <div class="text-center">
                    <i class="fas fa-check-circle text-2xl text-indigo-500 mb-2"></i>
                    <div class="font-bold text-gray-900 text-2xl">
                        {{ App\Models\Setting::get('projects_count', '5') }}+
                    </div>
                    <div class="text-sm">مشاريع منجزة</div>
                </div>
                <div class="text-center">
                    <i class="fas fa-users text-2xl text-indigo-500 mb-2"></i>
                    <div class="font-bold text-gray-900 text-2xl">
                        {{ App\Models\Setting::get('clients_count', '10') }}+
                    </div>
                    <div class="text-sm">عميل سعيد</div>
                </div>
                <div class="text-center">
                    <i class="fas fa-code text-2xl text-indigo-500 mb-2"></i>
                    <div class="font-bold text-gray-900 text-2xl">
                        {{ App\Models\Setting::get('experience_years', '2') }}+
                    </div>
                    <div class="text-sm">سنوات خبرة</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Skills Section -->
    <div class="mt-20" data-aos="fade-up" data-aos-delay="200">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                <i class="fas fa-cogs ml-3 gradient-text"></i> المهارات التقنية
            </h2>
            <p class="text-gray-500">التقنيات والأدوات التي أستخدمها</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach(\App\Models\Skill::orderBy('order')->get() as $skill)
            <div class="skill-badge rounded-2xl p-6 text-center card-hover cursor-pointer">
                <div class="text-5xl mb-3">{{ $skill->icon ?? '🚀' }}</div>
                <h3 class="text-lg font-bold text-gray-800">{{ $skill->name }}</h3>
                <p class="text-indigo-500 text-sm mt-2 font-semibold">{{ $skill->level }}</p>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Latest Projects Section -->
    @php $latestProjects = App\Models\Project::where('is_active', true)->orderBy('created_at', 'desc')->limit(3)->get(); @endphp
    @if($latestProjects->count() > 0)
    <div class="mt-20" data-aos="fade-up" data-aos-delay="400">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                <i class="fas fa-star ml-3 gradient-text"></i> أحدث مشاريعي
            </h2>
            <p class="text-gray-500">نماذج من أعمالي الأخيرة</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($latestProjects as $project)
            <div class="bg-white rounded-2xl overflow-hidden card-hover shadow-sm hover:shadow-xl border border-gray-100 flex flex-col h-full">
                <div class="h-48 flex items-center justify-center bg-gradient-to-br from-indigo-50 to-purple-50">
                    @if($project->image_url && file_exists(public_path($project->image_url)))
                        <img src="{{ asset($project->image_url) }}" class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-folder-open text-6xl text-gray-300"></i>
                    @endif
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $project->title }}</h3>
                    <p class="text-gray-500 text-sm mb-3">
                        <i class="fas fa-tag ml-1 text-indigo-400"></i> {{ $project->technologies }}
                    </p>
                    <p class="text-gray-600 text-sm leading-relaxed flex-grow">
                        {{ Str::limit($project->description, 120) }}
                    </p>
                    <a href="{{ route('projects') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-700 font-medium transition">
                        اقرأ المزيد <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection