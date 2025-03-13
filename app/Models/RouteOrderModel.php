<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteOrderModel extends Model
{
    use HasFactory;
	protected $table ='tbl_route_order_header','tbl_route_order_details';

}
