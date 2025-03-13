<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyColletionModel extends Model
{
    use HasFactory;
	protected $table='tbl_company_collection_header','tbl_company_collection_details';
}
