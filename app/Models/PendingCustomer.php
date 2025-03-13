<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendingCustomer extends Model
{
    use HasFactory;
	protected $table='tbl_pending_customer';
}
