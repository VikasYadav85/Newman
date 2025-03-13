<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierModel extends Model
{
    use HasFactory;
	protected $table='tbl_supplier';
    public function scopeActiveWithType($query, $id)
    {
        return $query->where('supplier_type_id', $id)
                     ->where('status', 'active')
                     ->orderByDesc('id');
    }
}
