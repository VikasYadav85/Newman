<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnOrderModel extends Model
{
    use HasFactory;
    protected $table='tbl_return_order_header','tbl_return_order_detail';
}
