<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\MaterialCategoryModel;
use App\Models\ManageCodeModel;
use App\Models\TypeModel;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class MaterialCategoryController extends Controller
 {
    public function list()
     {
		//$get_data = MaterialCategoryModel::all()->sortByDesc('id');
		$get_data = DB::table('tbl_material_category')
		->leftJoin('tbl_type', 'tbl_material_category.material_type_id', '=','tbl_type.id') 
		
		->select('tbl_material_category.*', 'tbl_type.type')
		->orderBy('id', 'DESC')->get();
		return view('Parameters_Configuration.material_category_list',compact('get_data'));
	 }
		
	public function add() 
	 { 
		 $result = DB::table('tbl_material_category')
			 ->select('tbl_material_category.*')->get()->sortByDesc('id')->first();			 
		
		//	$result =MaterialCategoryModel::get()->sortByDesc('id')->first();
			if($result=='')
		      {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->category_code;
			
			  }
			else
			
			  {
				 $getcode = $result->category_code; 
				 $last_code = ++$getcode;
			  }
			$material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			return view('Parameters_Configuration.material_category',compact('last_code','material_type'));
	  }
	
     public function edit($id)
	  {
		$get_data=MaterialCategoryModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('material_category_list'))->with('successMessage', "No Record Found");
			  } 

		$last_code = $get_data->category_code;
		$material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		return view('Parameters_Configuration.material_category',compact('get_data','last_code','material_type'));
	  }
	
	 public function save(Request $request)
	  {

		$data=new MaterialCategoryModel;
				
		if($request->updated_id) 
		  {
		
				$data = MaterialCategoryModel::find($request->updated_id);
				$data->category_code      = $request->category_code;
				$data->material_type_id   = $request->material_type;
				$data->category_name      = $request->category_name;
				$data->updated_user       = Session::get('user_id');
				$data->status             = $request->status;
				$data->save();
				return redirect(route('material_category_list'))->with('successMessage','Material Category Updated Successfully');	
				
		   }
		 else 
		   {	

			DB::beginTransaction();
		   try{

				$data->category_code     = $request->category_code;
				$data->material_type_id  = $request->material_type;
				$data->category_name     = $request->category_name;
				$data->created_user      = Session::get('user_id');
				$data->status            = $request->status;
				$data->save();

			DB::commit();
			return redirect(route('material_category_list'))->with('successMessage','Material Category  Added Updated Successfully');
           		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('material_category_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('material_category_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('material_category_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
 
		 }	    	
      }
	  
	  public function material_category_list_ajax()
	  { 
	    	 
		$query = DB::table('tbl_material_category')
		->leftJoin('tbl_type', 'tbl_material_category.material_type_id', '=','tbl_type.id') 
		->select('tbl_material_category.*', 'tbl_type.type');
		$get_filtered_datas = $query->orderBy('tbl_material_category.id', 'DESC')->get();

 
		 
		$stock_requests = [];
		foreach ($get_filtered_datas as $key => $get_filters) {
			$stock_requests[$key]['category_code'] = $get_filters->category_code;
			$stock_requests[$key]['category_name'] = ucfirst($get_filters->category_name); // Assuming  
			$stock_requests[$key]['type'] = $get_filters->type;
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
						<a class="dropdown-item" href="material_category/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 
 
					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		
   }
	    

 }
