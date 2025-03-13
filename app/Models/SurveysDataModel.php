<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveysDataModel extends Model
{
    use HasFactory;
	protected $table = 'tbl_survey_answer_header','tbl_survey_answer_details';
}
