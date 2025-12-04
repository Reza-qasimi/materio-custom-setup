<?php

namespace App\Http\Controllers;

use App\DataTables\UsersDataTable;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    public function index(UsersDataTable $dataTable)
    {
        try {
            return $dataTable->render('content.users.users-list');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function create()
    {
        try {
            $roles = Role::all();
            return view('content.users.create', compact('roles'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $profileImgPath = null;

            if ($request->hasFile('profile_img')) {
                $file = $request->file('profile_img');
                $fileName = 'user_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $profileImgPath = 'images/profile/' . $fileName;

                $file->move(public_path('images/profile'), $fileName);
            }

            User::create([
                'name'        => $request->name,
                'email'       => $request->email,
                'password'    => bcrypt($request->password),
                'role_id'     => $request->role,
                'profile_img' => $profileImgPath,
            ]);

            return redirect()->route('users')->with('success', 'User created successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while creating the user.']);
        }
    }

    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);
            $roles = Role::all();
            return view('content.users.edit', compact('user', 'roles'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while loading the user.']);
        }
    }

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $profileImgPath = $user->profile_img;

            if ($request->hasFile('profile_img')) {
                // Delete old file if exists
                if ($user->profile_img && File::exists(public_path($user->profile_img))) {
                    File::delete(public_path($user->profile_img));
                }

                $file = $request->file('profile_img');
                $fileName = 'user_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $profileImgPath = 'images/profile/' . $fileName;

                $file->move(public_path('images/profile'), $fileName);
            }

            $user->update([
                'name'        => $request->name,
                'email'       => $request->email,
                'role_id'     => $request->role,
                'profile_img' => $profileImgPath,
            ]);

            return redirect()->route('users')->with('success', 'User updated successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while updating the user.']);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            if ($user->profile_img && file_exists(public_path($user->profile_img))) {
                unlink(public_path($user->profile_img));
            }

            $user->delete();

            return redirect()->route('users')->with('success', 'User deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while deleting the user.');
        }
    }
}
