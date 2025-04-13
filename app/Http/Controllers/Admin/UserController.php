<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = __('admin.Users');
        $add_url = 'users/store';
        $edit_url = 'users/update';
        $delete_url = 'users/destroy';
        $data = User::latest()->get();
        $inputs = [
            [
                'type' => 'text',
                'name' => 'name',
                'label' => 'Enter username',
                'required' => 'required'
            ],
            [
                'type' => 'email',
                'name' => 'email',
                'label' => 'Enter user email',
                'required' => 'required'
            ],
        ];
        return view('admin.users.index', compact('title', 'add_url', 'edit_url', 'delete_url', 'data', 'inputs'));
    }
    public function update(Request $request)
    {
        $id = $request->id;
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);
        $data = $request->only(['name', 'email']);
        $user->update($data);
        return redirect()->back()->with('success', 'User created successfully!');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
