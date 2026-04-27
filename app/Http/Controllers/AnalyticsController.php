<?php
namespace App\Http\Controllers;
use App\Models\Department;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller {
    public function employeesPerDepartment() {
        return response()->json(Department::withCount('employees')->get());
    }
    public function avgSalaryPerDepartment() {
        $data = DB::table('employees')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->select('departments.name', DB::raw('AVG(employees.salary) as avg_salary'))
            ->groupBy('departments.name')
            ->get();
        return response()->json($data);
    }
    public function projectsPerDepartment() {
        return response()->json(Department::withCount('projects')->get());
    }
}