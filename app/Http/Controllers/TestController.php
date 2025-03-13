<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;


class TestController extends Controller
{ 
    public function test(){
        
        $ware_id= DB::table('tbl_warehouse')->get()->all();

        $ware_stock= DB::table('tbl_warehouse_stock')
        ->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id') 
		->select('tbl_warehouse.warehouse_name','tbl_warehouse.id as wid','tbl_warehouse_stock.*')
        ->get()->all();
		
      dd($ware_stock);
	  
       // return view('Field_Services.asset_bin_location_list',compact('get_data'));
    }
	 

}
