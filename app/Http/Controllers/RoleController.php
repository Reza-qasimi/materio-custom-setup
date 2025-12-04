<?php

namespace App\Http\Controllers;

use App\DataTables\RolesDataTable;
use App\Http\Requests\RoleStoreRequest;
use App\Http\Requests\RoleUpdateRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(RolesDataTable $dataTable)
    {
        try {
            return $dataTable->render('content.roles.roles-list');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function create()
    {
        try {
            $permissions = Permission::all()->groupBy('category');
            return view('content.roles.create', compact('permissions'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function store(RoleStoreRequest $request)
    {
        try {
            $role = new Role();
            $role->name = $request->name;
            $role->label = $request->label;
            $role->save();

            $role->permissions()->sync($request->permissions);

            return redirect()->route('roles')->with('success', 'Role created successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while creating the role.']);
        }
    }

    public function edit($id)
    {
        try {
            $role = Role::findOrFail($id);
            $permissions = Permission::all()->groupBy('category');
            $selectedPermissions = $role->permissions->pluck('id')->toArray();

            return view('content.roles.edit', compact('role', 'permissions', 'selectedPermissions'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while loading the role.']);
        }
    }

    public function update(RoleUpdateRequest $request, $id)
    {
        try {
            $role = Role::findOrFail($id);

            $role->name = $request->name;
            $role->label = $request->label;
            $role->save();

            $role->permissions()->sync($request->permissions);

            return redirect()->route('roles')->with('success', 'Role updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while updating the role.']);
        }
    }

    public function destroy($id)
    {
        try {
            $role = Role::findOrFail($id);
            $role->delete();

            return redirect()->route('roles')->with('success', 'Role deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while deleting the role.');
        }
    }
}
