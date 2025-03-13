<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesmanLoadModel extends Model
{
    use HasFactory;
	protected $table='tbl_route_salesmanload_header','tbl_route_salesmanload_details';
}
