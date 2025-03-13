<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyStockTransferModel extends Model
{
    use HasFactory;
	protected $table = 'tbl_company_stock_transfer_header','tbl_company_stock_transfer_details';
}
