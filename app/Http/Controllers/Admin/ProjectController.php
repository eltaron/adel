<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Image;
use App\Models\Project;
use App\Models\Project_interest;
use App\Models\Vedio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Projects';
        $add_url = 'projects/store';
        $edit_url = 'projects/update';
        $delete_url = 'projects/destroy';
        $data = Project::latest()->get();
        $inputs = [
            [
                'type' => 'file',
                'name' => 'images[]',
                'multible' => 'multiple',
                'label' => 'Enter Project images',
                'required' => 'required',
                'update_required' => ''
            ],
            [
                'type' => 'file',
                'name' => 'video',
                'multible' => '',
                'label' => 'Enter Project video',
                'required' => '',
                'update_required' => ''
            ],
            [
                'type' => 'select',
                'name' => 'category_id',
                'label' => 'choose category',
                'required' => 'required',
                'values' => Category::latest()->get()->pluck('name', 'id')
            ],
            [
                'type' => 'text',
                'name' => 'title',
                'label' => 'Enter Project title',
                'required' => 'required'
            ],
            [
                'type' => 'textarea',
                'name' => 'description',
                'label' => 'Enter Project description',
                'required' => 'required'
            ],
            [
                'type' => 'number',
                'name' => 'n_model',
                'label' => 'Enter Number Of Models',
                'required' => 'required'
            ],
            [
                'type' => 'number',
                'name' => 'n_unit',
                'label' => 'Enter number of unites',
                'required' => 'required'
            ],
            [
                'type' => 'number',
                'name' => 'area',
                'label' => 'Enter area',
                'required' => 'required'
            ]
        ];
        return view('admin.projects.index', compact('title', 'add_url', 'edit_url', 'delete_url', 'data', 'inputs'));
    }

    // Store function
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string',
            'description' => 'required|string',
            'n_model' => 'required|numeric',
            'n_unit' => 'required|numeric',
            'area' => 'required|numeric',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => 'nullable|mimes:mp4,webm,avi,mov|max:100000',
        ]);

        $project = Project::create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => nl2br(e($data['description'])),
            'n_model' => $data['n_model'],
            'n_unit' => $data['n_unit'],
            'area' => $data['area'],
        ]);

        // Upload images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/projects/images'), $filename);

                Image::create([
                    'project_id' => $project->id,
                    'img' => 'uploads/projects/images/' . $filename,
                    'filename' => $filename,
                ]);
            }
        }

        // Upload video
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $filename = Str::uuid() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/projects/videos'), $filename);

            Vedio::create([
                'project_id' => $project->id,
                'vid' => 'uploads/projects/videos/' . $filename,
                'filename' => $filename,
            ]);
        }

        return back()->with('success', 'Project created successfully.');
    }

    // Update function
    public function update(Request $request)
    {
        $id = $request->id;
        $project = Project::findOrFail($id);
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string',
            'description' => 'required|string',
            'n_model' => 'required|numeric',
            'n_unit' => 'required|numeric',
            'area' => 'required|numeric',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => 'nullable|mimes:mp4,webm,avi,mov|max:100000',
        ]);
        $description = $data['description'];
        if ($project->description != $data['description']) {
            $description = nl2br(e($data['description']));
        }
        $project->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $description,
            'n_model' => $data['n_model'],
            'n_unit' => $data['n_unit'],
            'area' => $data['area'],
        ]);

        // Upload new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/projects/images'), $filename);

                Image::create([
                    'project_id' => $project->id,
                    'img' => 'uploads/projects/images/' . $filename,
                    'filename' => $filename,
                ]);
            }
        }

        // Replace video
        if ($request->hasFile('video')) {
            // Delete old video
            if ($project->vedio) {
                File::delete(public_path($project->vedio->vid));
                $project->vedio->delete();
            }

            $video = $request->file('video');
            $filename = Str::uuid() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/projects/videos'), $filename);

            Vedio::create([
                'project_id' => $project->id,
                'vid' => 'uploads/projects/videos/' . $filename,
                'filename' => $filename,
            ]);
        }

        return back()->with('success', 'Project updated successfully.');
    }


    // Delete function
    public function destroy(Request $request)
    {

        $id = $request->id;
        $project = Project::findOrFail($id);
        // Delete images
        foreach ($project->image as $img) {
            File::delete(public_path($img->img));
            $img->delete();
        }

        // Delete video
        if ($project->vedio) {
            File::delete(public_path($project->vedio->vid));
            $project->vedio->delete();
        }

        $project->delete();

        return back()->with('success', 'Project deleted successfully.');
    }
    public function show($id)
    {
        $project = Project::with(['detail', 'interest'])->findOrFail($id);
        return view('admin.projects.show', compact('project'));
    }

    public function updateDetail(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'parking' => 'nullable|string',
            'warehouse' => 'nullable|string',
            'elevator' => 'nullable|string',
            'floor_material' => 'nullable|string',
            'area' => 'nullable|numeric',
            'room' => 'nullable|numeric',
            'bathroom' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'window_material' => 'nullable|string',
            'cooling_sys' => 'nullable|string',
            'heating_sys' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        $project->detail()->updateOrCreate(
            ['project_id' => $project->id],
            $validated
        );

        return back()->with('success', 'تم تحديث التفاصيل بنجاح');
    }

    public function deleteInterest($id)
    {
        Project_interest::findOrFail($id)->delete();
        return back()->with('success', 'تم حذف الطلب بنجاح');
    }
}
