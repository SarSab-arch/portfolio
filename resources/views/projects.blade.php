@extends('layouts.app')

@section('title', 'مشاريعي')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="text-center mb-12" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
            <i class="fas fa-rocket ml-3 gradient-text"></i> مشاريعي
        </h1>
        <p class="text-gray-500 text-lg">أهم المشاريع التي قمت بتطويرها بإحترافية</p>
    </div>
    
    <div class="grid md:grid-cols-2 gap-8">
        @php $projects = App\Models\Project::where('is_active', true)->orderBy('order')->get(); @endphp
        
        @forelse($projects as $project)
        <div class="bg-white rounded-2xl overflow-hidden card-hover shadow-sm border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="h-56 overflow-hidden relative group">
                @php 
                    // إعطاء الأولوية للصورة الرئيسية أولاً، ثم أول صورة إضافية إذا لم توجد رئيسية
                    $displayImage = $project->image_url; 
                    if(!$displayImage && $project->images->first()){
                        $displayImage = $project->images->first()->image_path;
                    }
                @endphp
                
                @if($displayImage && file_exists(public_path($displayImage)))
                    <img src="{{ asset($displayImage) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="{{ $project->title }}">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                        <i class="fas fa-code text-6xl text-gray-300"></i>
                    </div>
                @endif
            </div>
            
            <div class="p-6 flex flex-col flex-grow">
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $project->title }}</h3>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach(explode(',', $project->technologies) as $tech)
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                        {{ trim($tech) }}
                    </span>
                    @endforeach
                </div>
                
                <!-- الملخص أو جزء من الوصف -->
                <p class="text-gray-600 leading-relaxed flex-grow">
                    {{ $project->summary ?: Str::limit($project->description, 100) }}
                </p>
                
                <!-- زر عرض التفاصيل -->
                <a href="{{ route('project.detail', $project->id) }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-700 font-medium transition">
                    عرض التفاصيل <i class="fas fa-arrow-left mr-1"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-2 text-center text-gray-400 text-xl py-20">
            <i class="fas fa-inbox text-6xl mb-4"></i>
            <p>لا توجد مشاريع حالياً</p>
        </div>
        @endforelse
    </div>
</div>
@endsection