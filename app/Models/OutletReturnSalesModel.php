<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutletReturnSalesModel extends Model
{
    use HasFactory;
	protected $table= 'outlet_return_sales_header','outlet_return_sales_details';
}
