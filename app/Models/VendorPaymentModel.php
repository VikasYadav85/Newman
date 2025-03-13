<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorPaymentModel extends Model
{
    use HasFactory;
    protected $table='tbl_vendor_payment_header','tbl_vendor_payment_details';
}
