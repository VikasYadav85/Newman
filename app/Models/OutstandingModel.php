<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutstandingModel extends Model
{
    use HasFactory;
    protected $table='tbl_outstanding_details';

    public function customer()
    {
       return $this->belongsTo(CustomerModel::class, 'customer_id');
    }
    
}
