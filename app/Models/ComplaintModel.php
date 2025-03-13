<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintModel extends Model
{
    use HasFactory;
    protected $table = 'tbl_merchandising_complaint','tbl_merchandising_complaint_header';
}  
