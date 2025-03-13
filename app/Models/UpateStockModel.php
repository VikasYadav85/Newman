<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpateStockModel extends Model
{
    use HasFactory;
	protected $table='tbl_update_stock_header','tbl_update_stock_details';
}
