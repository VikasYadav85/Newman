<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PICountModel extends Model
{
    use HasFactory;
	protected $table='tbl_pi_count_header','tbl_pi_count_details';
}
