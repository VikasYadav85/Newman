<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnSalesModel extends Model
{
    use HasFactory;
	protected $table='tbl_return_sales_header','tbl_return_sales_details';
}
