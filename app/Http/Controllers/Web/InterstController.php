<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\New_interest;
use Illuminate\Http\Request;

class InterstController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = '';
            return view('web.interest.index',[
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return back()->with([
                'message' => 'error',
                'data' => $e->getMessage()
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:new_interests,email',
            'phone' => 'required|string|max:20',
            'area' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        New_interest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'area' => $request->area,
            'address' => $request->address,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'تم الإرسال بنجاح!');
    }
}
