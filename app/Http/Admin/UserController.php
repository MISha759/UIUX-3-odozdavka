<?php

namespace App\Http\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\RegistrationKey;

class UserController extends Controller
{

    public function index()
    {
        $users = User::paginate(15);
        $keys = RegistrationKey::with('user')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.panel', compact('users', 'keys'));
    }


    /** Key Managment */
    public function generateKey(Request $request)
    {
        $request->validate([
            'expires_in_days' => 'nullable|integer|min:1|max:365',
        ]);

        $expiresAt = $request->expires_in_days 
            ? now()->addDays($request->expires_in_days)
            : null;

        $key = RegistrationKey::create([
            'key' => RegistrationKey::generateKey(),
            'generated_by' => $request->user()->name,
            'expires_at' => $expiresAt,
        ]);

        return redirect()->route('admin.user.dashboard')
            ->with('success', "Registration key generated: {$key->key}");
    }

    public function deleteKey(RegistrationKey $key)
    {
        $key->delete();
        return redirect()->route('admin.user.dashboard')
            ->with('success', 'Registration key deleted successfully');
    }
}