<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $title = 'Messages';
        $add_url = 'subscriptions/store';
        $edit_url = 'subscriptions/update';
        $delete_url = 'subscriptions/destroy';
        $data = Mail::latest()->get();
        $inputs = [];

        return view('admin.subscriptions.index', compact('title', 'add_url', 'edit_url', 'delete_url', 'data', 'inputs'));
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        $message = Mail::findOrFail($id);
        $message->delete();
        return redirect()->back()->with('success', 'Subscription deleted successfully!');
    }
}
