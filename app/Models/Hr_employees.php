<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hr_employees extends Model
{
    use HasFactory;
    protected $table='hr_employees'; 
    public function user()
    {
        return $this->belongsTo(UserModel::class, 'created_user');
    }
}
