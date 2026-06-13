<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
  /* public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if(!auth()->check() || !auth()->user()->is_admin){
                abort(403, 'غير مصرح لك');
            }
            return $next($request);
        });
    }*/
    
    public function index()
    {
        $skills = Skill::orderBy('order')->get();
        return view('admin.skills.index', compact('skills'));
    }
    
    public function create()
    {
        return view('admin.skills.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        Skill::create($request->all());
        return redirect()->route('skills.index')->with('success', 'تمت الإضافة بنجاح');
    }
    
    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }
    
    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $skill->update($request->all());
        return redirect()->route('skills.index')->with('success', 'تم التحديث بنجاح');
    }
    
    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('skills.index')->with('success', 'تم الحذف بنجاح');
    }
}