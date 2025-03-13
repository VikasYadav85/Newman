<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CityTypeModel;
use App\Models\CountryTypeModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;


class CityController extends Controller
 {
   public function list()
    {
		
	  $get_data = DB::table('tbl_city')
		  ->leftJoin('tbl_country', 'tbl_city.Country_id', '=', 'tbl_country.id')
		  ->orderBy('id', 'DESC')
		  ->select('tbl_city.*', 'tbl_country.country_name','tbl_country.country_code')
		  ->get();
	  return view('Parameters_Configuration.city_list',compact('get_data'));
    }
	
   public function add()
    { 
	  $result =CityTypeModel::get()->sortByDesc('id')->first();
	  if($result=='')
		{
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->city_code;
			
		}
	  else
	    {
			$getcode = $result->city_code; 
			$last_code = ++$getcode;
		} 
	  $country= CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  return view('Parameters_Configuration.city',compact('country','last_code'));

    }
	
   public function edit($id)
    {
		$get_data=CityTypeModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('city_list'))->with('successMessage', "No Record Found");
			  } 

		$country= CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$last_code = $get_data->city_code;
        return view('Parameters_Configuration.city',compact('get_data','country','last_code'));
		
    }
	
   public function save(Request $request)
    {	
	    $data=new CityTypeModel;				
	    if($request->updated_id)
		  {			
			$data = CityTypeModel::find($request->updated_id);
			$data->city_code     = $request->city_code;
			$data->city_name     = $request->city_name;
			$data->country_id    = $request->country;
			$data->updated_user  = Session::get('user_id');
			$data->status        = $request->status;
			$data->save();

			return redirect(route('city_list'))->with('successMessage','City Updated Successfully');
 
		  } 
		else
		  { 	
			DB::beginTransaction();
		   try{		

			$data->city_code     = $request->city_code;
			$data->city_name     = $request->city_name;
			$data->country_id    = $request->country;
			$data->created_user  = Session::get('user_id');
			$data->status        = $request->status;
			$data->save();
 
			DB::commit();
			return redirect(route('city_list'))->with('successMessage','City Added Successfully');
          	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('city_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('city_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('city_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		  }	
    	 
    }
	public function city_list_ajax()
	{ 
	   
		$query = DB::table('tbl_city')
		->leftJoin('tbl_country', 'tbl_city.Country_id', '=', 'tbl_country.id')
		->select('tbl_city.*', 'tbl_country.country_name','tbl_country.country_code');
		  $get_filtered_datas = $query->orderBy('tbl_city.id', 'DESC')->get();

				  $stock_requests = [];
				  foreach ($get_filtered_datas as $key => $get_filters) {
					  $stock_requests[$key]['city_code'] = $get_filters->city_code;
					  $stock_requests[$key]['city_name'] = ucfirst($get_filters->city_name); // Assuming  
					  $stock_requests[$key]['country_name'] = $get_filters->country_name;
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
								  <a class="dropdown-item" href="city_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
		   
							  </ul>
						  </div>';
						  return $edit_button;
					  })
					  ->rawColumns(['action'])
					  ->make(true);
 } 
 }
