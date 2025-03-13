<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDebitNoteModel extends Model
{
	 use HasFactory;
	protected $table=('tbl_purchase_debit_note_header','tbl_purchase_debit_note_details');
   
}
