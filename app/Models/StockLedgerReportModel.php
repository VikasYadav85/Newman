<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLedgerReportModel extends Model
{
    use HasFactory;
	protected $table='tbl_stock_ledger_header','tbl_stock_ledger_details';
}
