<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = \App\Models\User::where('role', 'employee')->latest()->get();
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'emp_code' => 'required|unique:users,emp_code',
            'name' => 'required',
            'designation' => 'required',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required',
            'address' => 'required',
            //'password' => 'required|min:6',
        ]);

        $data = $request->all();
        $data['role'] = 'employee';
        $data['password'] = \Illuminate\Support\Facades\Hash::make('123456');
        $data['status'] = $request->has('status') ? 1 : 0;

        \App\Models\User::create($data);

        return redirect()->route('admin.employees.index')
                        ->with('success', 'Employee created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = \App\Models\User::where('role', 'employee')->findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = \App\Models\User::where('role', 'employee')->findOrFail($id);
        
        $request->validate([
            'emp_code' => 'required|unique:users,emp_code,' . $id,
            'name' => 'required',
            'designation' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'mobile' => 'required|digits:10|unique:users,mobile',
            'address' => 'required',
        ]);

        $data = $request->all();
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        } else {
            unset($data['password']);
        }
        $data['status'] = $request->has('status') ? 1 : 0;

        $employee->update($data);

        return redirect()->route('admin.employees.index')
                        ->with('success', 'Employee updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = \App\Models\User::where('role', 'employee')->findOrFail($id);
        $employee->delete();

        return redirect()->route('admin.employees.index')
                        ->with('success', 'Employee deleted successfully');
    }
}
