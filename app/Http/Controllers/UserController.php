<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $users = User::with('department','role')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $departments = Department::all();
        $roles = Role::all();
        return view('users.create', compact('departments','roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed',
            'department_id'=>'nullable|exists:departments,id',
            'role_id'=>'nullable|exists:roles,id',
        ]);
        $data['password'] = bcrypt($data['password']);
        User::create($data);
        return redirect()->route('users.index')->with('success','User created');
    }

    public function edit(User $user)
    {
        $departments = Department::all();
        $roles = Role::all();
        return view('users.edit', compact('user','departments','roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email,'.$user->id,
            'department_id'=>'nullable|exists:departments,id',
            'role_id'=>'nullable|exists:roles,id',
            'active'=>'nullable|boolean'
        ]);
        $user->update($data);
        return redirect()->route('users.index')->with('success','User updated');
    }

    public function destroy(User $user)
    {
        // toggle active to false (logical inactivation)
        $user->active = false;
        $user->save();
        return redirect()->route('users.index')->with('success','User deactivated');
    }
}