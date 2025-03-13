<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderModel extends Model
{
    use HasFactory;
	protected $table='tbl_company_order_header','tbl_company_order_detail';
}
