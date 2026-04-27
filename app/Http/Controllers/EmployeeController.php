<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller {
    public function index() {
        return response()->json(Employee::with('department')->get());
    }
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:employees',
            'position' => 'required|string',
            'salary' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
        ]);
        $employee = Employee::create($request->all());
        return response()->json($employee, 201);
    }
    public function show($id) {
        return response()->json(Employee::with('department')->findOrFail($id));
    }
    public function update(Request $request, $id) {
        $employee = Employee::findOrFail($id);
        $employee->update($request->all());
        return response()->json($employee);
    }
    public function destroy($id) {
        Employee::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}