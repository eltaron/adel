<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = '';
            return view('web.about.index',[
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return back()->with([
                'message' => 'error',
                'data' => $e->getMessage()
            ]);
        }
    }
}
