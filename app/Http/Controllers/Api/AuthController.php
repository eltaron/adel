<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\SaudiId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Rules\ValidIban;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'national_id' =>  ['required', new SaudiId],
            'birthdate' => 'nullable|date',
            'type' => 'required|in:individual,commercial',
            'commercial_record' => 'required_if:type,commercial|nullable|string|max:11|regex:/^[0-9]{10}$/',
            'commercial_record_file' => 'required_if:type,commercial|nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'proxy_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'related_national_id' =>  ['required', new SaudiId],
            'contract_type' => 'required|in:tenant,lessor',
            'phone' => ['nullable', 'regex:/^05[0-9]{8}$/', 'unique:users'],
            'iban' => ['required', new ValidIban],
            'email' => 'nullable|string|email|max:255|unique:users',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $userData = [
            'name' => $request->name,
            'national_id' => $request->national_id,
            'birthdate' => $request->birthdate,
            'type' => $request->type,
            'commercial_record' => $request->commercial_record,
            'related_national_id' => $request->related_national_id,
            'contract_type' => $request->contract_type,
            'phone' => $request->phone,
            'iban' => $request->iban,
            'email' => $request->email,
            'password' => Hash::make($request->national_id),
        ];

        if ($request->hasFile('commercial_record_file')) {
            $path = $request->file('commercial_record_file')->store('commercial_records', 'public');
            $userData['commercial_record_file'] = $path;
        }

        if ($request->hasFile('proxy_file')) {
            $path = $request->file('proxy_file')->store('proxies', 'public');
            $userData['proxy_file'] = $path;
        }

        $user = User::create($userData);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid login credentials',
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20|unique:users,phone,' . $user->id,
            'iban' => 'nullable|string|max:50',
            'commercial_record' => 'nullable|string|max:50',
            'commercial_record_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'proxy_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $userData = $request->only(['name', 'phone', 'iban', 'commercial_record']);

        if ($request->hasFile('commercial_record_file')) {
            if ($user->commercial_record_file) {
                Storage::disk('public')->delete($user->commercial_record_file);
            }
            $path = $request->file('commercial_record_file')->store('commercial_records', 'public');
            $userData['commercial_record_file'] = $path;
        }

        if ($request->hasFile('proxy_file')) {
            if ($user->proxy_file) {
                Storage::disk('public')->delete($user->proxy_file);
            }
            $path = $request->file('proxy_file')->store('proxies', 'public');
            $userData['proxy_file'] = $path;
        }

        $user->update($userData);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user,
        ]);
    }
}
