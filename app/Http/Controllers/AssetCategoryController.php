<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use App\Models\AssetCategoryModel;
use App\Models\AssetClassModel;

class AssetCategoryController extends Controller
{
    public function list()
	{
	 // $get_data = AssetCategoryModel::all()->sortByDesc('id');
		$get_data = DB::table('tbl_asset_category') 
		
		 ->select('tbl_asset_category.*')
		 ->orderBy('id', 'DESC')->get();
	  return view('Parameters_Configuration.asset_category_list',compact('get_data'));
	}
	
	public function add()
    {   
		$result = AssetCategoryModel::select('id','asset_category_code')
		->orderByDesc('id')
		->first();
		//  $result =AssetCategoryModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_category_code;
		  }
		else
		  {
			 $getcode = $result->asset_category_code; 
			 $last_code = ++$getcode; 
		  } 
		  $assets_class =AssetClassModel::all()->sortByDesc('id')->where('status', '=', 'active');
		return view('Parameters_Configuration.asset_category',compact('last_code','assets_class'));
	 }
	 
	 public function edit($id)
	 {
		$get_data=AssetCategoryModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('asset_category_list'))->with('successMessage', "No Record Found");
			  }  
		$last_code = $get_data->asset_category_code;
	
		return view('Parameters_Configuration.asset_category',compact('get_data','last_code'));
	 }
	 
	 public function save(Request $request)
	 {

		$data=new AssetCategoryModel;			
		if($request->updated_id)
		  {
		
			$data = AssetCategoryModel::find($request->updated_id);
			$data->asset_category_code=$request->asset_category_code;
			$data->asset_category_name=$request->asset_category_name;
			$data->updated_user= Session::get('user_id');
			$data->status=$request->status;
			$data->save();
			return redirect(route('asset_category_list'))->with('successMessage','Asset Category Updated Successfully');
	
		  }
		else 
		  {
		
			$data->asset_category_code=$request->asset_category_code;
			$data->asset_category_name=$request->asset_category_name;
			$data->created_user= Session::get('user_id');
			$data->status=$request->status;
			$data->save();
			return redirect(route('asset_category_list'))->with('successMessage','Asset Category Added Successfully');
		 
		  }	
		
	 }
	 
	  public function assetss_category_list_ajax()
	     {
		 
     
	    	header('Content-Type: application/json'); 
		
			$page = $_GET['page'];
			
		if(isset($_GET['limit'])){
				$limit = $_GET['limit'];
			}       
			else{
				$limit = 10;
			}
			  
          $totalCount = 0;
			$start = $page * $limit;
			
			$filter = '';
  
			if(isset($_GET['filter'])){
			  $_filter = urldecode($_GET['filter']);	
			  $_filter = json_decode($_filter);
			  
			  $filterdata = $_filter[0]->value;
			}  else  {
				$filterdata = '';
			}
   
	 
	      $get_data = DB::table('tbl_asset_category') 
			 
			 ->select('tbl_asset_category.*')
			->where(function($query) use ($filterdata) {
                $query->where('asset_category_code', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_asset_category.status', 'like', '%' . $filterdata . '%')
				->orWhere('asset_category_name', 'like', '%' . $filterdata . '%');
            })
			 ->orderBy('id', 'DESC')
			->take($limit)->skip($start)->get();
	   
   
			$responce="";
			
		       $data = '[ ';
  
				foreach($get_data as $row){
 
					$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"asset_category_code": "'.ucfirst($row->asset_category_code). '","asset_category_name":"'.ucfirst($row->asset_category_name).'","status":"'.ucfirst($row->status).'"';

					$data .= '},';
					 
				  }
				  
				$data = substr($data, 0, -1);
         
			 $totalCount =  DB::table('tbl_asset_category')->count();
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				   
				echo $responce;	
   }
}
