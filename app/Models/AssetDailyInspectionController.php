<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CheckTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\DailyInspectionModel;


use Illuminate\Support\Facades\DB;


class AssetDailyInspectionController extends Controller
{
    //
    public function list(){
        
         $get_data = DB::table('tbl_daily_inspection')
         ->select('tbl_daily_inspection.*')->orderBy('id', 'DESC')->get();
          //dd($get_data);
        return view('Field_Services.daily_inspection_list',compact('get_data'));
    }
	public function daily_inspection_ajax_list(Request $request)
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

			$get_data = DB::table('tbl_daily_inspection')
			 ->leftjoin('tbl_assets_category','tbl_daily_inspection.category_id','=','tbl_assets_category.id')
			 ->leftjoin('tbl_check_type','tbl_daily_inspection.check_id','=','tbl_check_type.id')
			 ->select('tbl_daily_inspection.*','tbl_assets_category.category_code','tbl_assets_category.category_name','tbl_check_type.check_code','tbl_check_type.description')

		->where(function($query) use ($filterdata) {
			$query->where('tbl_assets_category.category_name', 'like', '%' . $filterdata . '%')
			->orWhere('tbl_daily_inspection.pm_service', 'like', '%' . $filterdata . '%')
			->orWhere('tbl_check_type.description', 'like', '%' . $filterdata . '%')
			->orWhere('tbl_daily_inspection.status', 'like', '%' . $filterdata . '%');

		})
		->orderBy('id', 'DESC')
		->take($limit)->skip($start)->get();
		          
		 $responce="";
			
		    $data = '[ ';
      
			  foreach($get_data as $row){
			 
				$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"category_id": "'.$row->category_name.'","pm_service": "'.ucfirst($row->pm_service).'","check": "'.ucfirst($row->description).'","status": "' .ucfirst($row->status) .'"';

					$data .= '},'; 
          
				  }
				 
				  
				$data = substr($data, 0, -1);
        
			 $totalCount =  DB::table('tbl_daily_inspection')->count();
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				 echo $responce;

    }


    public function add(){

        $result =DailyInspectionModel::get()->sortByDesc('id')->first();
        $data =DB::table('tbl_check_type')
		  ->select('tbl_check_type.*')
		  ->where('tbl_check_type.status','=','active')
		  ->get();
        $category =DB::table('tbl_assets_category')
		->select('tbl_assets_category.*')
		->where('tbl_assets_category.status','=','active')
		->get();
		// if($result=='')
		//   {
		// 	$getcode = ManageCodeModel::where('id', 1)->first();
		// 	$last_code = $getcode->check_type_code;
		//   }
		// else
		//   {
		// 	 $getcode = $result->check_code; 
		// 	 $last_code = ++$getcode; 
		//   }
          
       
        return view('Field_Services.add_daily_inspection',compact('result','data','category'));
    }

    
    public function edit($id){

        $get_data = DailyInspectionModel::find($id);
		 
		$check_type =DB::table('tbl_check_type')
		->select('tbl_check_type.*')
		->where('status','=','active')
		->get();
	  $category_type =DB::table('tbl_assets_category')
	  ->select('tbl_assets_category.*')
	  ->where('status','=','active')
	  ->get();
       
        return view('Field_Services.add_daily_inspection',compact('get_data','category_type','check_type'));
    }

    public function save(Request $request){

	   $data=new DailyInspectionModel;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = DailyInspectionModel::find($request->updated_id);         
		 $data->category_id          =$request->category_id;
		 $data->pm_service   =$request->pm_service;
		 $data->check_id   =$request->check_id;
		  $data->status              =$request->status;

		 $data->save();

		 return redirect(route('daily_inspection_list'))->with('successMessage','Daily Inspection Updated Successfully');
	
	   } else
	       {
			        
            $data->category_id          =$request->category_id;
            $data->pm_service   =$request->pm_service;
            $data->check_id   =$request->check_id;
             $data->status              =$request->status;
   
            $data->save();
			 
		     return redirect(route('daily_inspection_list'))->with('successMessage','Daily Inspection Added Successfully');
		   } 

    }


}
