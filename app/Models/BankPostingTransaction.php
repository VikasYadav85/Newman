<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankPostingTransaction extends Model
{
    use HasFactory;
    protected $table='tbl_bank_posting_header';
}
