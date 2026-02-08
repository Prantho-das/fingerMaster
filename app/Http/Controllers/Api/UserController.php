<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = \App\Models\User::query();

        if ($request->has('biometric_id')) {
            $users->where('biometric_id', $request->biometric_id);
        }

        return \App\Http\Resources\UserResource::collection($users->paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'biometric_id' => 'nullable|string|unique:users,biometric_id',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'biometric_id' => $validated['biometric_id'],
        ]);

        return new \App\Http\Resources\UserResource($user);
    }

    /**
     * Display the specified resource.
     */
    public function show(\App\Models\User $user)
    {
        return new \App\Http\Resources\UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$user->id,
            'biometric_id' => 'sometimes|nullable|string|unique:users,biometric_id,'.$user->id,
        ]);

        $user->update($validated);

        return new \App\Http\Resources\UserResource($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\User $user)
    {
        $user->delete();

        return response()->noContent();
    }
}
