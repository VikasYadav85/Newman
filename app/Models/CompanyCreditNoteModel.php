<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyCreditNoteModel extends Model
{
    use HasFactory;
	protected $table='tbl_company_credit_note_header','tbl_company_credit_note_details';
}
