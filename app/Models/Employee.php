<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    /**
     * Fields that can be mass assigned.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
        'salary',
        'avatar',
        'serial_number',
    ];

    /**
     * Configure employee model events.
     */
    protected static function booted()
    {
        // Automatically generate the next serial number
        // when a new employee is created.
        static::creating(function ($employee) {
            $lastSerial = Employee::max('serial_number') ?? 0;

            $employee->serial_number = $lastSerial + 1;
        });

        // Reorder serial numbers after an employee is deleted.
        static::deleted(function ($employee) {
            Employee::where(
                'serial_number',
                '>',
                $employee->serial_number
            )->decrement('serial_number');
        });
    }
}
