<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectTaskModel extends Model
{
    use HasFactory;
    protected $table ='tbl_project_task_header','tbl_project_task_details'
}
