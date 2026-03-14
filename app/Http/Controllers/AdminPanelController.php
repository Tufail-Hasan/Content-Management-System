<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\AdminPanel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminPanelController extends Controller
{
    public function index()
    {
        $admins = AdminPanel::latest()->get();
        return view('admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6'
        ]);

        AdminPanel::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('admins.index')
            ->with('success', 'Admin created successfully');
    }

    public function edit(AdminPanel $admin)
    {
        return view('admins.edit', compact('admin'));
    }

    public function update(Request $request, AdminPanel $admin)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|min:6'
        ]);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $admin->password
        ]);

        return redirect()->route('admins.index')
            ->with('success', 'Admin updated successfully');
    }

    public function destroy(AdminPanel $admin)
    {
        $admin->delete();

        return redirect()->route('admins.index')
            ->with('success', 'Admin deleted successfully');
    }
}
