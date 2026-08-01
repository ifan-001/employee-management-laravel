<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Employee::distinct('department')->count('department');
        $totalSalary = Employee::sum('salary');
        $recentEmployees = Employee::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'totalSalary',
            'recentEmployees'
        ));
    }
}
