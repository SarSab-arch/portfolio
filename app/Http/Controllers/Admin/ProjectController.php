<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
  
    
    public function index()
    {
        $projects = Project::orderBy('order')->get();
        return view('admin.projects.index', compact('projects'));
    }
    
    public function create()
    {
        return view('admin.projects.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'technologies' => 'required|string',
            'description' => 'required|string',
            'summary' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'additional_images.*' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048'
        ]);
        
        // إنشاء المشروع بدون الصور أولاً
        $project = new Project();
        $project->title = $request->title;
        $project->technologies = $request->technologies;
        $project->description = $request->description;
        $project->summary = $request->summary;
        $project->github_link = $request->github_link;
        $project->is_active = $request->has('is_active') ? 1 : 0;
        $project->order = $request->order ?? 0;
        
        // حفظ الصورة الرئيسية
        if($request->hasFile('image')){
            $extension = $request->file('image')->getClientOriginalExtension();
            $filename = time() . '_main.' . $extension;
            $path = 'images/projects/';
            $request->file('image')->move(public_path($path), $filename);
            $project->image_url = $path . $filename;
        }
        
        $project->save();
        
        // حفظ الصور الإضافية
        if($request->hasFile('additional_images')){
            foreach($request->file('additional_images') as $image) {
                $extension = $image->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;
                $path = 'images/projects/';
                $image->move(public_path($path), $filename);
                
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path . $filename
                ]);
            }
        }
        
        return redirect()->route('projects.index')->with('success', 'تمت إضافة المشروع بنجاح');
    }
    
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }
    
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'technologies' => 'required|string',
            'description' => 'required|string',
            'summary' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'additional_images.*' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048'
        ]);
        
        // تحديث بيانات المشروع
        $project->title = $request->title;
        $project->technologies = $request->technologies;
        $project->description = $request->description;
        $project->summary = $request->summary;
        $project->github_link = $request->github_link;
        $project->is_active = $request->has('is_active') ? 1 : 0;
        $project->order = $request->order ?? 0;
        
        // تحديث الصورة الرئيسية
        if($request->hasFile('image')){
            // حذف الصورة القديمة
            if($project->image_url && file_exists(public_path($project->image_url))){
                unlink(public_path($project->image_url));
            }
            $extension = $request->file('image')->getClientOriginalExtension();
            $filename = time() . '_main.' . $extension;
            $path = 'images/projects/';
            $request->file('image')->move(public_path($path), $filename);
            $project->image_url = $path . $filename;
        }
        
        $project->save();
        
        // إضافة صور إضافية جديدة
        if($request->hasFile('additional_images')){
            foreach($request->file('additional_images') as $image) {
                $extension = $image->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;
                $path = 'images/projects/';
                $image->move(public_path($path), $filename);
                
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path . $filename
                ]);
            }
        }
        
        return redirect()->route('projects.index')->with('success', 'تم تحديث المشروع بنجاح');
    }
    
    public function destroy(Project $project)
    {
        // حذف الصور المرتبطة
        foreach($project->images as $image){
            if(file_exists(public_path($image->image_path))){
                unlink(public_path($image->image_path));
            }
            $image->delete();
        }
        
        // حذف الصورة الرئيسية
        if($project->image_url && file_exists(public_path($project->image_url))){
            unlink(public_path($project->image_url));
        }
        
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'تم حذف المشروع بنجاح');
    }
    
    private function uploadImage($image)
    {
        $extension = $image->getClientOriginalExtension();
        $filename = time() . '_' . uniqid() . '.' . $extension;
        $path = 'images/projects/';
        $image->move(public_path($path), $filename);
        return $path . $filename;
    }
    
    public function show($id)
    {
        $project = Project::with('images')->findOrFail($id);
        return view('admin.projects.show', compact('project'));
    }
    
    private function uploadMultipleImages($images, $projectId)
    {
        foreach($images as $image) {
            $extension = $image->getClientOriginalExtension();
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $path = 'images/projects/';
            $image->move(public_path($path), $filename);
            
            ProjectImage::create([
                'project_id' => $projectId,
                'image_path' => $path . $filename
            ]);
        }
    }
    
    public function deleteImage($id)
    {
        $image = ProjectImage::findOrFail($id);
        if(file_exists(public_path($image->image_path))) {
            unlink(public_path($image->image_path));
        }
        $image->delete();
        return response()->json(['success' => true]);
    }
}