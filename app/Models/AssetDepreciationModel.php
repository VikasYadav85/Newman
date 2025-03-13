<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetDepreciationModel extends Model
{
    use HasFactory;
	protected $table = 'tbl_asset_depreciation';

    public function depreciationmethod()
    {
        return $this->belongsTo(DepreciationModel::class, 'depreciaton_method');
    }  

}
