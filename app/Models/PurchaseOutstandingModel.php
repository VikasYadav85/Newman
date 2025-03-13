<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOutstandingModel extends Model
{
    use HasFactory;
    protected $table='tbl_purchase_outstanding';

    public function supplier()
    {
       return $this->belongsTo(SupplierModel::class, 'supplier_id');
    }
    
}
