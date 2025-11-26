<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()) {
            $users = User::with('role')->select('users.*');
            return DataTables::of($users)
                ->addColumn('role', fn($user) => $user->role?->name)
                ->addColumn('actions', function($user){
                    return view('content.users.partials.actions', compact('user'));
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        return view('content.users.index');
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed',
            'role_id'=>'nullable|exists:roles,id',
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
            'role_id'=>$request->role_id
        ]);

        return redirect()->route('users.index')->with('success','User added');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user','roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email,'.$user->id,
            'password'=>'nullable|min:6|confirmed',
            'role_id'=>'nullable|exists:roles,id',
        ]);

        $user->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password ?: $user->password,
            'role_id'=>$request->role_id
        ]);

        return redirect()->route('users.index')->with('success','User updated');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['success'=>true]);
    }
}
