<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\New_interest;
use Illuminate\Http\Request;

class InterestController extends Controller
{
    public function index()
    {
        $title = 'Interests';
        $add_url = 'interests/store';
        $edit_url = 'interests/update';
        $delete_url = 'interests/destroy';
        $data = New_interest::latest()->get();
        $inputs = [];

        return view('admin.interests.index', compact('title', 'add_url', 'edit_url', 'delete_url', 'data', 'inputs'));
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        $message = New_interest::findOrFail($id);
        $message->delete();
        return redirect()->back()->with('success', 'Interests deleted successfully!');
    }
}
