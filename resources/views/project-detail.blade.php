@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="max-w-5xl mx-auto px-4">
    
    <div data-aos="fade-up">
        <a href="{{ route('projects') }}" class="inline-block mb-6 text-indigo-600 hover:text-indigo-700">
            <i class="fas fa-arrow-right ml-2"></i> العودة إلى المشاريع
        </a>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- الصورة الرئيسية -->
            <div class="h-96 overflow-hidden bg-gray-100">
                @if($project->image_url && file_exists(public_path($project->image_url)))
                    <img src="{{ url($project->image_url) }}" class="w-full h-full object-cover" alt="{{ $project->title }}">
                @elseif($project->images->first())
                    <img src="{{ url($project->images->first()->image_path) }}" class="w-full h-full object-cover" alt="{{ $project->title }}">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-image text-6xl text-gray-300"></i>
                    </div>
                @endif
            </div>
            
            <div class="p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $project->title }}</h1>
                
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach(explode(',', $project->technologies) as $tech)
                    <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-sm">
                        {{ trim($tech) }}
                    </span>
                    @endforeach
                </div>
                
                <!-- الوصف الكامل -->
                <div class="prose max-w-none mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-3">وصف المشروع</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $project->description }}</p>
                </div>
                
                <!-- معرض الصور الإضافية -->
                @if($project->images->count() > 0)
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-3">معرض الصور</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($project->images as $image)
                        <div class="rounded-xl overflow-hidden shadow-sm h-40">
                            <img src="{{ url($image->image_path) }}" class="w-full h-full object-cover" alt="صورة المشروع">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- روابط المشروع -->
                @if($project->github_link && $project->github_link != '#')
                <div class="flex justify-center">
                    <a href="{{ $project->github_link }}" target="_blank" class="btn-primary text-white px-8 py-3 rounded-full font-semibold inline-flex items-center gap-2">
                        <i class="fas fa-external-link-alt"></i> زيارة المشروع
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection