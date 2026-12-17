<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index(){
    $admin = Auth::guard('admin')->user();
    return view('admin.settings', compact('admin'));
}

    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {

            // delete old profile pic
            if ($admin->avatar) {
                Storage::disk('public')->delete($admin->avatar);
            }

            // store new profile pic
            $validated['avatar'] = $request->file('avatar')
                ->store('avatars', 'public');
        }

        $admin->update($validated);

        return redirect()->route('admin.settings')
            ->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return back()->with('success', 'Password changed successfully!');
    }
    public function deleteProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();  

        Auth::guard('admin')->logout();

        $admin->delete();

    
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Your profile has been deleted successfully.');
    }

        
}

