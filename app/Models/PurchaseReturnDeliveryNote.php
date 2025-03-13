<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturnDeliveryNote extends Model
{
    use HasFactory;
    protected $table=('tbl_purchase_return_delivery_header' , 'tbl_purchase_return_delivery_details');
}
