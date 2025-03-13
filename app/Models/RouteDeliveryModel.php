<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteDeliveryModel extends Model
{
    use HasFactory;
	protected $table='tbl_route_delivery_header','tbl_route_delivery_details';
}
