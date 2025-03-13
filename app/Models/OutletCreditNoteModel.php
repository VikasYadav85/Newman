<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutletCreditNoteModel extends Model
{
    use HasFactory;

	protected $table= 'tbl_outlet_credit_note_header','tbl_outlet_credit_note_details';

}
