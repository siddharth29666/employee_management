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
        'position',
        'salary'
    ];

    public function addresses()
    {
        return $this->hasMany(EmployeeAddress::class);
    }
}
