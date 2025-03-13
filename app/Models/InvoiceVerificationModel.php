<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceVerificationModel extends Model
{
    use HasFactory;
    protected $table=('tbl_invoice_verification_header','tbl_invoice_verification_details');
}
