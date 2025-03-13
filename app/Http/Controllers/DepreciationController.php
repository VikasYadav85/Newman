<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DepreciationModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
 
class DepreciationController extends Controller
{
  
    public function list(){
        
        $get_data = DB::table('tbl_depreciation')
         ->select('tbl_depreciation.*')->orderBy('id', 'DESC')->get();
       
        return view('Field_Services.depreciation_list',compact('get_data'));
    }
	public function depreciation_ajax_list(Request $request)
	 {
		     
			$get_data = DB::table('tbl_depreciation')
               ->select('tbl_depreciation.*')->orderBy('id', 'DESC')->get();
               
				$stock_requests = [];
				foreach ($get_data as $key => $get_filters) {
					$stock_requests[$key]['depresion_code'] = $get_filters->depresion_code;
					$stock_requests[$key]['description'] = ucfirst($get_filters->description);    
						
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
							<a class="dropdown-item" href="depreciation/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
		
		
						</ul>
					</div>';
	
		
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
						 
     } 
 
    public function add(){

		$result = DepreciationModel::select('id','depresion_code')
		->orderByDesc('id')
		->first();

        // $result =DepreciationModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->depreciation_code;
		  }
		else
		  {
			 $getcode = $result->depresion_code; 
			 $last_code = ++$getcode; 
		  }
          
       
        return view('Field_Services.depreciation',compact('last_code'));
    }

    
    public function edit($id){

        $get_data = DepreciationModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('depreciation_list'))->with('successMessage', "No Record Found");
			  } 
			  
        return view('Field_Services.depreciation',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new DepreciationModel;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = DepreciationModel::find($request->updated_id);         
		 $data->depresion_code          =$request->depresion_code;
		 $data->description             =$request->description;
		 $data->status                  =$request->status;
		 $data->company_id              = Session::get('company_id');
		 $data->updated_user            = Session::get('user_id');
		 $data->save();

		 return redirect(route('depreciation_list'))->with('successMessage','Depreciation Method Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{
				
				$data->depresion_code           =$request->depresion_code;
				$data->description              =$request->description;
				$data->status                  =$request->status;
				$data->company_id              = Session::get('company_id');
				$data->created_user            = Session::get('user_id');
				$data->save();
			 
				DB::commit();
				return redirect(route('depreciation_list'))->with('successMessage','Depreciation Method Added Successfully');
        
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
			
					return redirect(route('depreciation_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('depreciation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('depreciation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
