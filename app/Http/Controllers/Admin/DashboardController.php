<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\massege;
use App\Models\News;
use App\Models\Project;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $data = massege::latest()->paginate(10);
            return view('admin.home.index', [
                'data' => $data,
                'categories' => Category::count(),
                'users' => User::count(),
                'projects' => Project::count(),
                'news' => News::count()
            ]);
        } catch (\Exception $e) {
            return back()->withErrors([
                'message' => 'error',
                'data' => $e->getMessage()
            ]);
        }
    }
}
