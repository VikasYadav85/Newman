<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignMaterialModel extends Model
{
    use HasFactory;
	protected $table='tbl_assign_material_header','tbl_assign_material_details';
}
