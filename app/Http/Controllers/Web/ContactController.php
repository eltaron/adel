<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\massege;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = '';
            return view('web.contact.index',[
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return back()->with([
                'message' => 'error',
                'data' => $e->getMessage()
            ]);
        }
    }

    public function contact(Request $request)
    {   
        $validatedData = $request->validate([
            'massage' => 'required|string'
        ]);
            $masseg = new massege();
            $masseg->frname = $request->fr;
            $masseg->lsname = $request->ls;
            $masseg->email = $request->email;
            $masseg->phone = $request->phone;
            $masseg->massege = $validatedData['massage'];
            $masseg->save();
        return back()->with('success', 'تم الارسال بنجاح');
    }
}
