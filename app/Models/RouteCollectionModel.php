<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteCollectionModel extends Model
{
    use HasFactory;
	protected $table= 'tbl_route_collection_header','tbl_route_collection_details';
}
