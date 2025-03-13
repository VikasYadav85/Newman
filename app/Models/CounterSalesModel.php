<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounterSalesModel extends Model
{
    use HasFactory;
	protected $table='tbl_outlet_counter_sales_header','tbl_outlet_counter_sales_details';
}
