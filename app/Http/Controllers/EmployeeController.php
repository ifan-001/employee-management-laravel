<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        $search = request('search');

        $employees = Employee::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('department', 'like', '%' . $search . '%');
            })
            ->orderBy('serial_number', 'asc')  
            ->paginate(5)
            ->appends(request()->query());

        return view('employees.index', compact('employees', 'search'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits:11',
            'department' => 'required',
            'salary' => 'required|numeric',
            'avatar' => 'nullable|file|mimes:jpeg,png,jpg,gif',
        ], [
            'phone.digits' => 'Phone number must be exactly 11 digits.',
            'phone.numeric' => 'Phone number must contain only numbers.',
            'phone.required' => 'Phone number is required.',
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'department.required' => 'Department is required.',
            'salary.required' => 'Salary is required.',
            'salary.numeric' => 'Salary must be a number.',
            'avatar.mimes' => 'Only JPG, PNG, GIF images are allowed.',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        Employee::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'department' => $request->department,
            'salary' => $request->salary,
            'avatar' => $avatarPath,
            // serial_number automatically set in model
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully!');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits:11',
            'department' => 'required',
            'salary' => 'required|numeric',
            'avatar' => 'nullable|file|mimes:jpeg,png,jpg,gif',
        ], [
            'phone.digits' => 'Phone number must be exactly 11 digits.',
            'phone.numeric' => 'Phone number must contain only numbers.',
            'phone.required' => 'Phone number is required.',
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'department.required' => 'Department is required.',
            'salary.required' => 'Salary is required.',
            'salary.numeric' => 'Salary must be a number.',
            'avatar.mimes' => 'Only JPG, PNG, GIF images are allowed.',
        ]);

        // Handle Avatar Upload
        if ($request->hasFile('avatar')) {
            // Delete old image
            if ($employee->avatar && Storage::disk('public')->exists($employee->avatar)) {
                Storage::disk('public')->delete($employee->avatar);
            }

            // Store new image
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $employee->avatar = $avatarPath;
        }

        // Update other fields
        $employee->name = $request->name;
        $employee->email = $request->email;
        $employee->phone = $request->phone;
        $employee->department = $request->department;
        $employee->salary = $request->salary;
        $employee->save();

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        // Delete avatar if exists
        if ($employee->avatar && Storage::disk('public')->exists($employee->avatar)) {
            Storage::disk('public')->delete($employee->avatar);
        }

        // Delete employee (serial_number will be auto-updated in model)
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }
}
