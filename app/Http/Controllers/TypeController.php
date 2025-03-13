<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\TypeModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class TypeController extends Controller
 {
   public function list()
    {
	 
		$get_data = DB::table('tbl_type')
		->orderBy('id', 'DESC')
	    ->select('tbl_type.*')
		->get();    
		return view('System_Configuration.type_list',compact('get_data'));
		
    }

	public function ajax_list()
	{
 

	$role = login_role_info();
		$query = DB::table('tbl_type')
		->select('tbl_type.*','main_gl.gl_name as main_gls','grir.gl_name as grirs','main_consumption.gl_name as main_consumptions','main_adjustment.gl_name as main_adjustments')
		->leftJoin('tbl_gl_master as main_gl','tbl_type.gl_code','main_gl.gl_code')
		->leftJoin('tbl_gl_master as grir','tbl_type.gr_ir_gl','grir.gl_code')
		->leftJoin('tbl_gl_master as main_consumption','tbl_type.consuption_gl','main_consumption.gl_code')
		->leftJoin('tbl_gl_master as main_adjustment','tbl_type.adjustment_gl','main_adjustment.gl_code');
		$get_filtered_datas = $query->orderBy('tbl_type.id', 'DESC')->get();

 
		 
		$stock_requests = [];
		foreach ($get_filtered_datas as $key => $get_filters) {
			$stock_requests[$key]['material_type_code'] = $get_filters->type_code;
			$stock_requests[$key]['material_type'] = ucfirst($get_filters->type); // Assuming  
			$stock_requests[$key]['material_code'] = $get_filters->material_code;
			$stock_requests[$key]['gl_code'] = $get_filters->gl_code.'/'.$get_filters->main_gls;
			$stock_requests[$key]['consumption'] = $get_filters->consuption_gl.'/'.$get_filters->main_consumptions;
			$stock_requests[$key]['GR_IR_gl'] = $get_filters->gr_ir_gl.'/'.$get_filters->grirs;
			$stock_requests[$key]['adjustment'] = $get_filters->adjustment_gl.'/'.$get_filters->main_adjustments;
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
						<a class="dropdown-item" href="type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 
 
					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		

	}
	
	
   public function add()
    { 	
		$result =TypeModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->type_code;
			
		  }
		else
		  {
			 $getcode = $result->type_code; 
			 $last_code = ++$getcode;
		 }
			return view('System_Configuration.type',compact('last_code'));
			//dd(add);
     }  
	
    public function edit($id)
     {
	    // dd($id);
		$get_data=TypeModel::find($id);
		//$country= CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $last_code = $get_data->type_code;
 
	    return view('System_Configuration.type',compact('get_data','last_code'));
		
     }
	
    public function save(Request $request)
     {	

	   $data=new TypeModel;
  
	   if($request->updated_id)
		 {			
			$data = TypeModel::find($request->updated_id);
			$data->type_code       = $request->type_code;
			$data->material_code   = $request->material_code;
			$data->type            = $request->type;
			$data->consuption_gl   = $request->consumption_gl;
			$data->gr_ir_gl        = $request->GR_IR_gl;
			$data->gl_code         = $request->gl_code;
			$data->adjustment_gl   = $request->adjustment_gl;
			$data->updated_user    = Session::get('user_id');
			$data->status          = $request->status;
			$data->save();

			return redirect(route('type_list'))->with('successMessage','Material Type Updated Successfully');
 
		 } 
		else
		 { 
			DB::beginTransaction();
			try{

					$data->type_code       = $request->type_code;
					$data->material_code   = $request->material_code;
					$data->type            = $request->type;
					$data->consuption_gl   = $request->consumption_gl;
					$data->gl_code         = $request->gl_code;
					$data->gr_ir_gl        = $request->GR_IR_gl;
					$data->adjustment_gl   = $request->adjustment_gl;
					$data->created_user    = Session::get('user_id');
					$data->status          = $request->status;
					$data->save();

				DB::commit();
				return redirect(route('type_list'))->with('successMessage','Material Type Added Successfully');
            
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			 
		      }	
    	 
     }
	 
 }


