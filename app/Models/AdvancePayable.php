<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvancePayable extends Model
{
    protected $table='advance_payables'; 
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
       'Approved_By'
    ];
    use HasFactory;
}
