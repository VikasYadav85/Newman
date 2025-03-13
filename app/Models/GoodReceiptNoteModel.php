<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodReceiptNoteModel extends Model
{
    use HasFactory;
	protected $table=('tbl_good_receipt_note_header','tbl_good_receipt_note_details');
}
