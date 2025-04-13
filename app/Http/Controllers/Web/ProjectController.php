<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use App\Models\Project_detail;
use App\Models\Project_interest;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = Project_detail::latest()->get();
            $cat = Category::latest()->get();
            return view('web.project.index',[
                'data' => $data,
                'cat' => $cat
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
        $data = Project::where('id', $id)->first();
        return view('web.project.jj', [
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        // Validate the form inputs
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:20',
            'massage' => 'nullable|string|max:1000',
        ]);

        Project_interest::create([
            'project_id' => $request->project_id,
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'massage' => $request->massage, 
        ]);

        return back()->with('success', 'تم تسجيل الاهتمام بهذا المشروع بنجاح');
    }
}
