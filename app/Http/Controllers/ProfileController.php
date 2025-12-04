<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

use function PHPUnit\Framework\throwException;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('content.profile.index', compact('user'));
    }


    public function update(UpdateProfileRequest $request)
    {
        try {
            $user = User::findOrFail(Auth::id());

            if ($request->hasFile('profile_img')) {
                if ($user->profile_img && File::exists(public_path($user->profile_img))) {
                    File::delete(public_path($user->profile_img));
                }

                $file = $request->file('profile_img');
                $fileName = 'user_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/profile'), $fileName);
                $user->profile_img = 'images/profile/' . $fileName;
            }

            $user->name = $request->name;
            $user->email = $request->email;
            $user->save();

            return redirect()->route('profile')->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'An error occurred while updating your profile.']);
        }
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        try {
            $user = User::findOrFail(Auth::id());

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password does not match']);
            }

            $user->password = bcrypt($request->password);
            $user->save();

            return redirect()->route('profile')->with('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while updating your password. ']);
        }
    }
}
