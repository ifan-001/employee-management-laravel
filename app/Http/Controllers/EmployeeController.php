<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display the employee list with search and pagination.
     */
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

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required|numeric|digits:11',
                'department' => 'required',
                'salary' => 'required|numeric',
                'avatar' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            ],
            [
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
            ]
        );

        // Upload the employee avatar if a file was provided.
        $avatarPath = null;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')
                ->store('avatars', 'public');
        }

        // Create the employee record.
        Employee::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'department' => $request->department,
            'salary' => $request->salary,
            'avatar' => $avatarPath,
            // serial_number is automatically handled by the Employee model.
        ]);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully!');
    }

    /**
     * Show the form for editing an existing employee.
     */
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update an existing employee.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate(
            [
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required|numeric|digits:11',
                'department' => 'required',
                'salary' => 'required|numeric',
                'avatar' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            ],
            [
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
            ]
        );

        // Replace the old avatar when a new one is uploaded.
        if ($request->hasFile('avatar')) {

            if (
                $employee->avatar &&
                Storage::disk('public')->exists($employee->avatar)
            ) {
                Storage::disk('public')->delete($employee->avatar);
            }

            $employee->avatar = $request->file('avatar')
                ->store('avatars', 'public');
        }

        // Update employee information.
        $employee->name = $request->name;
        $employee->email = $request->email;
        $employee->phone = $request->phone;
        $employee->department = $request->department;
        $employee->salary = $request->salary;

        $employee->save();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    /**
     * Delete an employee and their associated avatar.
     */
    public function destroy(Employee $employee)
    {
        // Remove the employee avatar from storage before deleting the record.
        if (
            $employee->avatar &&
            Storage::disk('public')->exists($employee->avatar)
        ) {
            Storage::disk('public')->delete($employee->avatar);
        }

        // Delete the employee record.
        // Serial numbers are automatically handled by the Employee model.
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }
}
