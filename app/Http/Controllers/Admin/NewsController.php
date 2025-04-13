<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'News';
        $add_url = 'news/store';
        $edit_url = 'news/update';
        $delete_url = 'news/destroy';
        $data = News::latest()->get();
        $inputs = [
            [
                'type' => 'file',
                'name' => 'img',
                'multible' => '',
                'label' => 'Enter News image',
                'required' => 'required',
                'update_required' => ''
            ],
            [
                'type' => 'text',
                'name' => 'title',
                'label' => 'Enter News title',
                'required' => 'required'
            ],
            [
                'type' => 'textarea',
                'name' => 'discription',
                'label' => 'Enter News description',
                'required' => 'required'
            ],
        ];
        return view('admin.news.index', compact('title', 'add_url', 'edit_url', 'delete_url', 'data', 'inputs'));
    }

    // Store function
    public function store(Request $request)
    {
        $request->validate([
            'img' => 'required|file|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required|string|max:255',
            'discription' => 'nullable|string',
        ]);
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('news'), $fileName);
            $logoPath = 'news/' . $fileName; // This is the path to store in DB
        }
        News::create([
            'img' => $logoPath,
            'title' => $request->input('title'),
            'discription' => nl2br(e($request->input('discription'))),
        ]);

        return redirect()->back()->with('success', 'News created successfully!');
    }

    // Update function
    public function update(Request $request)
    {
        $id = $request->id;
        $News = News::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'img' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'discription' => 'nullable|string'
        ]);
        $data = $request->only(['title', 'discription']);
        if ($News->discription != $data['discription']) {
            $data['discription'] = nl2br(e($data['discription']));
        }
        if ($request->hasFile('img')) {
            // Delete old image if it exists
            if ($News->img && file_exists(public_path($News->img))) {
                unlink(public_path($News->img));
            }

            // Upload new image to public/news
            $file = $request->file('img');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('news'), $fileName);

            // Save relative path to DB
            $data['img'] = 'news/' . $fileName;
        }
        $News->update($data);
        return redirect()->back()->with('success', 'News created successfully!');
    }

    // Delete function
    public function destroy(Request $request)
    {
        $id = $request->id;
        $News = News::findOrFail($id);
        if ($News->img && file_exists(public_path($News->img))) {
            unlink(public_path($News->img));
        }
        $News->delete();
        return redirect()->back()->with('success', 'News created successfully!');
    }
}
