<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = News::latest()->get();
            return view('web.news.index',[
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return back()->with([
                'message' => 'error',
                'data' => $e->getMessage()
            ]);
        }
    }

    public function show($id)
{
    $data = News::where('id', $id)->first();
    $news = News::latest()->take(3)->get();
    return view('web.news.detail', [
        'data' => $data,
        'news' => $news,
    ]);
}
}
