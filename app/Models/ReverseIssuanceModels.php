<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReverseIssuanceModels extends Model
{
    use HasFactory;
	protected $table = 'tbl_reverse_issuance_header','tbl_reverse_issuance_details';
}
