<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CommissionRangeModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class CommissionRangeController extends Controller
  {
	public function list()
	 {
		//$get_data=CountryTypeModel::get()->all();
		
		$get_data = CommissionRangeModel::all()->sortByDesc('id');
		
		//dd($get_data);
		
		return view('Parameters_Configuration.commission_range_list',compact('get_data'));
	 }
		
    public function add()
	 { 
		 $result =CommissionRangeModel::get()->sortByDesc('id')->first();
		 if($result=='')
		   {
			 $getcode = ManageCodeModel::where('id', 1)->first();
			 $last_code = $getcode->commission_range;
		   }
		 else
		   {
			 $getcode = $result->range_code; 
			 $last_code = ++$getcode;
		   } 
			return view('Parameters_Configuration.commission_range',compact('last_code'));
	 }
	
	public function edit($id)
	 {
		$get_data=CommissionRangeModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('commission_range_list'))->with('successMessage', "No Record Found");
			  } 

		$last_code = $get_data->range_code;
		
		return view('Parameters_Configuration.commission_range',compact('get_data','last_code'));
	 }

	public function save(Request $request)
	 {
		$data=new CommissionRangeModel;			
		if($request->updated_id) 
		  {
			$data = CommissionRangeModel::find($request->updated_id);
			$data->range_code=$request->range_code;
			$data->range=$request->range;
			$data->updated_user= Session::get('user_id');
            $data->company_id= Session::get('company_id');
			$data->status=$request->status;
			$data->save();
			return redirect(route('commission_range_list'))->with('successMessage','Commission Range Updated Successfully');
		  } 
	    else 
		  {
			DB::beginTransaction();
		try{

			$data->range_code=$request->range_code;
			$data->range=$request->range;
			$data->created_user= Session::get('user_id');
            $data->company_id= Session::get('company_id');
			$data->status=$request->status;
			$data->save();

			DB::commit();
			return redirect(route('commission_range_list'))->with('successMessage','Commission Range Added Successfully');
            		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('commission_range_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('commission_range_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('commission_range_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		  }	
	
	}
    
	 public function exportexcel()
	 
	{
		return Excel::download(new CompanyTypeExport,'companytypeexcel.xlsx');
		
	}
	
	
	public function commission_range_list_ajax()
	{
	   

		 $query = DB::table('tbl_commission_range')
		  ->select('tbl_commission_range.*');
		  $get_filtered_datas = $query->orderBy('tbl_commission_range.id', 'DESC')->get();


	   
		  $stock_requests = [];
		  foreach ($get_filtered_datas as $key => $get_filters) {
			  $stock_requests[$key]['range_code'] = $get_filters->range_code;
			  $stock_requests[$key]['range'] = ucfirst($get_filters->range); // Assuming  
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
						  <a class="dropdown-item" href="commission_range_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
   
   
					  </ul>
				  </div>';
  
   
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
		  
  
		  
 }
	
 }
