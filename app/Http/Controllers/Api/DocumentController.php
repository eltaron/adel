<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    public function index(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر أو المستأجر للعقد
        if ($contract->lessor_id !== $user->id && $contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $documents = Document::where('contract_id', $contract->id)->get();

        return response()->json(['documents' => $documents]);
    }

    public function store(Request $request, Contract $contract)
    {
        $user = $request->user();

        // التحقق من أن المستخدم هو المؤجر للعقد
        if ($contract->lessor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'required|string',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $path = $request->file('file')->store('contract_documents/' . $contract->id, 'public');

            $document = Document::create([
                'contract_id' => $contract->id,
                'type' => $request->type,
                'file_path' => $path,
                'file_name' => $request->file('file')->getClientOriginalName()
            ]);

            return response()->json([
                'message' => 'Document uploaded successfully',
                'document' => $document
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error uploading document: ' . $e->getMessage()], 500);
        }
    }

    public function show(Request $request, Document $document)
    {
        $user = $request->user();
        $document->load('contract');

        // التحقق من أن المستخدم هو المؤجر أو المستأجر للعقد المرتبط بالمستند
        if ($document->contract->lessor_id !== $user->id && $document->contract->tenant_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['document' => $document]);
    }

    public function destroy(Request $request, Document $document)
    {
        $user = $request->user();
        $document->load('contract');

        // التحقق من أن المستخدم هو المؤجر للعقد المرتبط بالمستند
        if ($document->contract->lessor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            // حذف الملف
            Storage::disk('public')->delete($document->file_path);

            // حذف السجل
            $document->delete();

            return response()->json(['message' => 'Document deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting document: ' . $e->getMessage()], 500);
        }
    }
}
