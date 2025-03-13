<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CheckTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\DailyInspectionModel;


use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;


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
		    
		 

			$get_data = DB::table('tbl_daily_inspection')
			 ->leftjoin('tbl_assets_category','tbl_daily_inspection.category_id','=','tbl_assets_category.id')
			 ->leftjoin('tbl_check_type','tbl_daily_inspection.check_id','=','tbl_check_type.id')
			 ->select('tbl_daily_inspection.*','tbl_assets_category.category_code','tbl_assets_category.category_name','tbl_check_type.check_code','tbl_check_type.description')->get();
	  
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['category_name'] = $get_filters->category_name;
						$stock_requests[$key]['pm_service'] = ucfirst($get_filters->pm_service); // Assuming  
						$stock_requests[$key]['description'] = $get_filters->description;
						 
						$stock_requests[$key]['status'] = ucfirst($get_filters->status);
						$stock_requests[$key]['id'] = $get_filters->id;
					}
					
					return Datatables::of($stock_requests)
						->addColumn('action', function ($stock_requests) {
							$edit_button = '<div class="dropdown">
								<button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
									<i class="fas fa-ellipsis-v"></i>
								</button>
								<ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
									<a class="dropdown-item" href="add_daily_inspection/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
			 
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					
      }


    public function add(){

		
        $result =DailyInspectionModel::get()->sortByDesc('id')->first();
        $data =DB::table('tbl_check_type')
		  ->select('tbl_check_type.*')
		  ->where('tbl_check_type.status','=','active')
		  ->orderBy('id','desc')
		  ->get();
        $category =DB::table('tbl_assets_category')
		->select('tbl_assets_category.*')
		->where('tbl_assets_category.status','=','active')
		->orderBy('id','desc')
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
		 
		if (!is_object($get_data)) {
			return redirect(route('daily_inspection_list'))->with('successMessage', "No Record Found");
			  } 

		$check_type =DB::table('tbl_check_type')
		->select('tbl_check_type.*')
		->where('status','=','active')
		->orderBy('id','desc')
		->get();
	  $category_type =DB::table('tbl_assets_category')
	  ->select('tbl_assets_category.*')
	  ->where('status','=','active')
	  ->orderBy('id','desc')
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
