<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessSalary extends Model
{
     use HasFactory;
     protected $table='process_salaries';

     protected $fillable = [
        'company_id',
        'month',
        'emp_id',
        'status',
        'created_user',
           
    ];
    
     public function details()
     {
         return $this->hasMany(ProcessSalaryDetails::class);
     }

}
