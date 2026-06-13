<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Project;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function projects()
    {
        $projects = Project::where('is_active', true)->get();
        
        // إذا لم يكن هناك مشاريع في قاعدة البيانات، نضيف مشروعين افتراضيين
        if ($projects->isEmpty()) {
            $projects = collect([
                (object)[
                    'title' => 'منصة حجز الرحلات',
                    'technologies' => 'PHP, MySQL, Bootstrap',
                    'description' => 'مشروع تخرج الجامعة. نظام متكامل لحجز الرحلات الداخلية.',
                    'image_url' => null,
                    'github_link' => '#'
                ],
                (object)[
                    'title' => 'منصة حجز الخدمات',
                    'technologies' => 'Laravel, Livewire, TailwindCSS',
                    'description' => 'نظام مرن لحجز الخدمات المختلفة مع دعم متعدد للبائعين.',
                    'image_url' => null,
                    'github_link' => '#'
                ]
            ]);
        }
        
        return view('projects', compact('projects'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|min:10'
        ]);

        // حفظ الرسالة في قاعدة البيانات
        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return back()->with('success', 'تم إرسال رسالتك بنجاح! سأتواصل معك قريباً.');
    }
}
