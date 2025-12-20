<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Specify the table if it's not 'employees'
    protected $table = 'employee';

    protected $primaryKey = 'id';

    // Specify fillable fields for mass assignment
    protected $fillable = [
        'uuid',
        'first_name',
        'last_name',
        'email',
        'phone',
        'dob',
        'role',
        'image',
        'is_active',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'phone' => 'integer',
        'role' => 'integer',
        'is_active' => 'boolean',
        'status' => 'boolean',
        'dob' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $timestamps = true;
}
