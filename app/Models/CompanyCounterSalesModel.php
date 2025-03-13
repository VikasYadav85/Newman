<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyCounterSalesModel extends Model
{
    use HasFactory;
	protected $table='tbl_route_invoice_header','tbl_route_invoice_details';
}
}
