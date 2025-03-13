<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseInfoRecord extends Model
{
    use HasFactory;
    protected $table ='tbl_purchase_info_record_header','tbl_purchase_info_record_details';
}
