<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInvoiceModel extends Model
{
    use HasFactory;
	protected $table='tbl_company_invoice_header','tbl_company_invoice_details';
}
