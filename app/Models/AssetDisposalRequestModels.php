<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetDisposalRequestModels extends Model
{
    use HasFactory;
	protected $table = 'tbl_asset_disposal_request','tbl_asset_disposal_request_details';
}
