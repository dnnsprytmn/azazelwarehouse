<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the admin profile.
     */
    public function edit()
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();
        return view('admin.profile.edit', compact('admin'));
    }

    /**
     * Update the admin profile.
     */
    public function update(Request $request)
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name'                     => 'required|string|max:255',
            'email'                    => 'required|email|unique:admins,email,' . $admin->id,
            'current_password'         => 'nullable|required_with:new_password',
            'new_password'             => 'nullable|min:6|confirmed',
            'new_password_confirmation' => 'nullable|min:6',
        ]);

        $admin->name  = $request->name;
        $admin->email = $request->email;

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $admin->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Password saat ini salah.'])
                    ->withInput();
            }
            $admin->password = Hash::make($request->new_password);
        }

        Admin::where('id', $admin->id)->update(
            array_filter([
                'name'     => $admin->name,
                'email'    => $admin->email,
                'password' => $request->filled('new_password')
                    ? Hash::make($request->new_password)
                    : null,
            ], fn($v) => $v !== null)
        );

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
