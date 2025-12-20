<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index()
    {
        return response()->json(Employee::all());
    }

    public function showView($id)
    {
        $employee = Employee::findOrFail($id);
        return response()->json($employee);
    }

    // add new employee
    public function store(Request $request)
    {
        $employee = Employee::create([
            'uuid'       => Str::uuid(),
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'dob'        => $request->dob,
            'role'       => $request->role,
            'image'      => $request->image,
            'status'     => $request->status ?? 1,
            'is_active'  => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        return response()->json([
            'message' => 'Employee created successfully',
            'data'    => $employee
        ], 201);
    }
    // edit employee
    public function update(Request $request, $id)
{
    $employee = Employee::findOrFail($id);

    $employee->update([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'email'      => $request->email,
        'phone'      => $request->phone,
        'dob'        => $request->dob,
        'role'       => $request->role,
        'image'      => $request->image,
        'status'     => $request->status,
        'updated_by' => 1,
    ]);

    return response()->json([
        'message' => 'Employee updated successfully'
    ]);
}
    // delete employee
public function destroy($id)
{
    $employee = Employee::findOrFail($id);
    $employee->delete();

    return response()->json([
        'message' => 'Employee deleted successfully'
    ]);
}

}
