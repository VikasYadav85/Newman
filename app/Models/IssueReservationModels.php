<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueReservationModels extends Model
{
    use HasFactory;
	protected $table ='tbl_issue_reservation_header','tbl_issue_reservation_details';
}
