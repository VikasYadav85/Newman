<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\BrandTypeModel;
use App\Models\ManageCodeModel;
use App\Models\TypeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class BrandTypeController extends Controller
 {
  public function list()
   {
	  $get_data = BrandTypeModel::all()->sortByDesc('id');
				
	  return view('Parameters_Configuration.brand_type_list',compact('get_data'));
   }
		
  public function add()
   { 
	  $result =BrandTypeModel::get()->sortByDesc('id')->first();
	  if($result=='') 
	    {		  
		  $getcode = ManageCodeModel::where('id', 1)->first();
		  $last_code = $getcode->brand_code;
		}	
	  else
	    {
		   $getcode = $result->brand_code; 
		   $last_code = ++$getcode;
		}
	   $material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
	   return view('Parameters_Configuration.brand_type',compact('last_code','material_type'));
		
	}
		
   public function edit($id)
    {
		$get_data=BrandTypeModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('brand_type_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->brand_code;
		$material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');	
		return view('Parameters_Configuration.brand_type',compact('get_data','last_code','material_type'));
	 }
	   
   public function save(Request $request)
	{
	   $data=new BrandTypeModel;
		 if($request->updated_id) 
		   {			
				$data = BrandTypeModel::find($request->updated_id);
				$data->brand_code      = $request->brand_code;
				$data->brand_name      = $request->brand_name;
				$data->material_type   = $request->material_type;
				$data->updated_user    = Session::get('user_id');
				$data->status          = $request->status;
				$data->save();
		     return redirect(route('brand_type_list'))->with('successMessage','Brand Type Updated Successfully');
		   }
		 else
		   {
			DB::beginTransaction();
			try{
				$data->brand_code     = $request->brand_code;
				$data->brand_name     = $request->brand_name;
				$data->material_type  = $request->material_type;
				$data->created_user   = Session::get('user_id');
				$data->status         = $request->status;
				$data->save();

			 DB::commit();
			 return redirect(route('brand_type_list'))->with('successMessage','Brand Type Added Successfully');

			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('brand_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('brand_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('brand_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 
    }

	public function brand_type_list_ajax()
	{
	   
		   
 
		$query = DB::table('tbl_brand_type')
		   
		  ->select('tbl_brand_type.*');
		  $get_filtered_datas = $query->orderBy('tbl_brand_type.id', 'DESC')->get();


	   
		  $stock_requests = [];
		  foreach ($get_filtered_datas as $key => $get_filters) {
			  $stock_requests[$key]['brand_code'] = $get_filters->brand_code;
			  $stock_requests[$key]['brand_name'] = ucfirst($get_filters->brand_name);  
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
						  <a class="dropdown-item" href="brand_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
   
   
					  </ul>
				  </div>';
  
   
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
		  
		   
 }



 }
