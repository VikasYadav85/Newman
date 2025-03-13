<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignInventoryModel extends Model
{
    use HasFactory;
	protected $table='tbl_assign_inventory_header','tbl_assign_inventory_details';
}
