<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerModel extends Model
{
    use HasFactory;
	protected $table='tbl_customer';


    // public function lastTransaction()
    // {
    //     return $this->hasOne(SalesmanInvoiceModel::class)->selectRaw('SUM(tbl_route_invoice_header.total_invoice_value) as last_transaction');
    // }

    // public function lastTransaction()
    // {
    //     return $this->hasOne(SalesmanInvoiceModel::class)->selectRaw('SUM(tbl_route_invoice_header.total_invoice_value) as last_transaction');
    // }

    // public function lastTransaction()
    // {
    //     return $this->hasOne(SalesmanInvoiceModel::class)->selectRaw('SUM(tbl_route_invoice_header.total_invoice_value) as last_transaction');
    // }

    // public function lastTransaction()
    // {
    //     return $this->hasOne(SalesmanInvoiceModel::class)->selectRaw('SUM(tbl_route_invoice_header.total_invoice_value) as last_transaction');
    // }

    // public function totalInvoiceValue()
    // {
    //     return $this->hasOne(ReturnSalesHeader::class)->selectRaw('SUM(total_invoice_value) as total_invoice_value');
    // }

}
