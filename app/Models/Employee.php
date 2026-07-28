<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Authenticatable
{
    use HasApiTokens;//allow php alasses to reuse functionality

    protected $table = 'employees';

    protected $fillable = [
        'role_id',
        'department_id',
        'designation_id',
        'employee_code',
        'full_name',
        'official_email',
        'mobile_number',
        'gender',
        'date_of_birth',
        'joining_date',
        'salary',
        'password',
        'status'
    ];

    protected $hidden = [
        'password',
    ];
}