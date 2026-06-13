<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        }
        
        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة']);
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect('/');
    }
    
public function sendMessage(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string|min:10'
    ]);

    // حفظ في قاعدة البيانات
    Message::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
    ]);

    // جلب البريد الإلكتروني من قاعدة البيانات
    $adminEmail = Setting::get('contact_email', 'your-email@gmail.com');

    // إرسال بريد إلكتروني
    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'messageContent' => $request->message
    ];

    Mail::send([], [], function ($message) use ($data, $adminEmail) {
        $message->to($adminEmail)
                ->subject('رسالة جديدة من موقعك')
                ->setBody("
                    اسم المرسل: {$data['name']}
                    بريد المرسل: {$data['email']}
                    المحتوى: {$data['messageContent']}
                ", 'text/plain');
    });

    return back()->with('success', 'تم إرسال رسالتك بنجاح! سأتواصل معك قريباً.');
}
}