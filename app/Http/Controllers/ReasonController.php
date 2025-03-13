<?php

namespace App\Http\Controllers;
use App\Models\ReasonModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;
  
class ReasonController extends Controller
{
    public function list()
	 {
		//$get_data=CountryTypeModel::get()->all();
		
		$get_data = ReasonModel::all()->sortByDesc('id');
		
		//dd($get_data);
		
		return view('Parameters_Configuration.reason_list',compact('get_data'));
	 }
	
	 public function add()
	{ 
		 $result =ReasonModel::get()->sortByDesc('id')->first();
		if($result=='')
	      {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->reason_code;
		  }
		else
		  {
			 $getcode = $result->reason_code; 
			 $last_code = ++$getcode;
		  } 
			return view('Parameters_Configuration.reason',compact('last_code'));
	}
	
	public function edit($id)
	{
		$get_data=ReasonModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('reason_list'))->with('successMessage', "No Record Found");
			  } 

		$last_code = $get_data->reason_code;
		
		return view('Parameters_Configuration.reason',compact('get_data','last_code'));
	}
	
	public function save(Request $request)
	{
		$data=new ReasonModel;			
		if($request->updated_id) 
		  {
				$data = ReasonModel::find($request->updated_id);
				$data->reason_code    = $request->reason_code;
				$data->reason_name    = $request->reason_name;
				$data->updated_user   = Session::get('user_id');
				$data->status         = $request->status;
				$data->reason_type    = $request->reason_type;
				$data->save();
			return redirect(route('reason_list'))->with('successMessage','Reason Updated Successfully');
		  } 
	    else 
	      {
			DB::beginTransaction();
		  try{
				$data->reason_code   = $request->reason_code;
				$data->reason_name   = $request->reason_name;
				$data->created_user  = Session::get('user_id');
				$data->status        = $request->status;
				$data->reason_type   = $request->reason_type;
				$data->save();

			DB::commit();
			return redirect(route('reason_list'))->with('successMessage','Reason Added Successfully');
          	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
				 }
				else
				 {
					return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
			 }

		  }	
		
	 }
	 public function reason_list_ajax(Request $request)
	 { 
		 ini_set('memory_limit',-1);
			  
		 if ($request->ajax())
		  {
				
			 $get_data = DB::table('tbl_reason')
					 ->select('tbl_reason.*')
					 ->orderBy('id', 'DESC')
					 ->get();
			 
		  $warehouse_stock=array();
		  foreach($get_data as $key=>$get_filter)
		   {
				 $reson_type='';
					  
				 if($get_filter->reason_type==1)
				  {
					 $reson_type='Good Reason';
				  }
				 else if($get_filter->reason_type==2)
				  {
					 $reson_type='Bad Reason';
				  }
 
				$warehouse_stock[$key]['reason_code'] = $get_filter->reason_code;
				$warehouse_stock[$key]['reason_name'] = $get_filter->reason_name;
				$warehouse_stock[$key]['reason_type'] = $reson_type;
				$warehouse_stock[$key]['status']      = $get_filter->status;
				$warehouse_stock[$key]['id']          = $get_filter->id;
 
		   }  
		 return Datatables::of($warehouse_stock)
			->addColumn('action', function ($warehouse_stock) {
				$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button><ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"><a class="dropdown-item" href="reason/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true">Edit</i> </a></ul></div>';
				
				return $edit_button;  
			})
		  ->rawColumns(['action'])
		  ->make(true);
		}
	 }

	 
}
