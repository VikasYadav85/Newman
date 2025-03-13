<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leavehistory extends Model
{
    use HasFactory;

    protected $table='tbl_leave_histories';

    protected $fillable = [
        'leave_type_id',
        'emp_id',
        'leave_quota',
        'leave_date',
       
    ];

}
