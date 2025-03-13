<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetMasterModel;


class QrCodeController extends Controller
{
    //
    public function index($id)
    {
        $get_data = AssetMasterModel::find($id);
        return view('Field_Services.qrcode',compact('get_data'));
      
    }
    
}
