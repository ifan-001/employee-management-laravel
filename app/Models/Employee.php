<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
        'salary',
        'avatar',
        'serial_number'
    ];

    // Serial Number Auto Generate
    protected static function booted()
    {
        static::creating(function ($employee) {
            $lastSerial = Employee::max('serial_number') ?? 0;
            $employee->serial_number = $lastSerial + 1;
        });

        static::deleted(function ($employee) {
            // Delete হলে পরের গুলোর serial_number আপডেট হবে
            Employee::where('serial_number', '>', $employee->serial_number)
                ->decrement('serial_number');
        });
    }
}
