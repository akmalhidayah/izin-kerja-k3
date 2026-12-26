<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserPanelController extends Controller
{
    public const DEFAULT_PASSWORD = '@ohs123st';

    public function index(Request $request)
{
    $query = User::with('role');

    // 🔍 SEARCH
    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    // 🎯 FILTER USER TYPE
    if ($request->filled('usertype')) {
        $query->where('usertype', $request->usertype);
    }

    $users = $query->latest()->paginate(10);

    return view('admin.user-panel.index', compact('users'));
}
    public function create()
    {
        $roles = Role::all();
        return view('admin.user-panel.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'usertype' => 'required|in:admin,user,pgo',
            'role_id' => 'nullable|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'usertype' => $request->usertype,
            'role_id' => $request->role_id,
            'password' => Hash::make(self::DEFAULT_PASSWORD),
        ]);

        return redirect()->route('admin.userpanel.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.user-panel.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'usertype' => 'required|in:admin,user,pgo',
            'role_id' => 'nullable|exists:roles,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'usertype' => $request->usertype,
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.userpanel.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.userpanel.index')->with('success', 'User berhasil dihapus.');
    }
}
