<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisposalCheckOutModels extends Model
{
    use HasFactory;
	protected $table='tbl_disposal_checkout_header','tbl_disposal_checkout_details';
	
}
 