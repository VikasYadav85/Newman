<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesmanUploadModel extends Model
{
    use HasFactory;
	protected $table='tbl_route_unload_header','tbl_route_unload_details';
}
