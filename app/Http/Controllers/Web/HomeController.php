<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use App\Models\News;
use App\Models\Project_detail;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $news = News::latest()->take(3)->get();
        $project = Project_detail::latest()->take(4)->get();
        return view('web.home.index',[
            'news' => $news,
            'projects' => $project
        ]); 

    }

    public function mail(Request $request)
    {
        $request->validate([
            'mail' => 'required|email',
        ]);

        Mail::create([
            'email' => $request->mail,
        ]);

        return back()->with('success', 'تم الاشتراك');
    }
}
