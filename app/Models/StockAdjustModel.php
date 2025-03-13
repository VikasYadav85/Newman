<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustModel extends Model
{
    use HasFactory;
	protected $table='tbl_stock_adjust_header','tbl_stock_adjust_details';  
}
