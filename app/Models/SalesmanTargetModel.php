<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesmanTargetModel extends Model
{
    use HasFactory;
	protected $table = 'tbl_salesman_target','tbl_total_sales_qty','tbl_total_sales_amt','tbl_total_count_qty','tbl_total_count_amt';
}
