<?php

namespace App\Http\Controllers; 
use Illuminate\Http\Request;
use App\Models\CityTypeModel;
use App\Models\SitesModels;
use App\Models\ManageCodeModel;
use App\Models\CountryTypeModel; 
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SitesController extends Controller 
{
     
    public function list(){
        
        $get_data = DB::table('tbl_sites')
        ->leftJoin('tbl_country','tbl_sites.country','=','tbl_country.id')
        ->select('tbl_sites.*','tbl_country.country_code','tbl_country.country_name')->orderBy('id', 'DESC')->get();
		 $country = CountryTypeModel::where('status','=','active')->get();
        
        // dd($get_data);
        return view('Field_Services.sites_list',compact('get_data','country'));
    }
	public function sites_list_ajax(Request $request)
			{
		   
		 
		 
				$get_data = DB::table('tbl_sites')
        ->leftJoin('tbl_country as countrys','tbl_sites.country','=','countrys.id')
         ->leftJoin('tbl_city as citys','tbl_sites.city','=','citys.id')
        ->select('tbl_sites.*','countrys.country_name','citys.city_name')->get();
	  
		$stock_requests = [];
		foreach ($get_data as $key => $get_filters) {
			$stock_requests[$key]['site_code'] = $get_filters->site_code;
			$stock_requests[$key]['site_name'] = ucfirst($get_filters->site_name); // Assuming  
			$stock_requests[$key]['address'] = $get_filters->address;
			$stock_requests[$key]['city_name'] = $get_filters->city_name;
			$stock_requests[$key]['country_name'] = $get_filters->country_name;
			$stock_requests[$key]['postal_code'] = $get_filters->postal_code;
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
						<a class="dropdown-item" href="sites/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 	                     <a class="dropdown-item" href="sites_view/' . $stock_requests['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i></a>

					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		 	 
    }
 
    public function add(){ 
	
		$result = SitesModels::select('id','site_code')
		->orderByDesc('id')
		->first();

	//  $result =SitesModels::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->site_code;
		  }
		else
		  {
			 $getcode = $result->site_code; 
			 $last_code = ++$getcode; 
		  }
        $country = CountryTypeModel::where('status','=','active')->OrderByDesc('id')->get(); 
        

        return view('Field_Services.sites',compact('country','last_code'));
    }
	  
	public function get_country_city($country,$city_select)
		{
			//dd($country);
			$g_city=CityTypeModel::all()->sortByDesc('id')->where('country_id',$country)->where('status', '=', 'active');
			//dd($g_city); 
			 ?>
		   <option  value="">     </option>
		   <?php
		foreach($g_city as $g_city)
		  {
			?> 
			 
			  <option  <?php if($g_city->id==$city_select){ echo "selected"; } ?> value="<?php echo $g_city->id ?>"  ><?php echo $g_city->city_code.' - '.ucfirst($g_city->city_name) ?></option>	
		    <?php  	   	
		  }
 
	  }
	  
      public function view($id){
        
      $get_data = DB::table('tbl_sites as site')
         ->leftJoin('tbl_country as country','site.country','=','country.id')
         ->leftJoin('tbl_city as city','site.city','=','city.id')
        ->select('site.*', 'city.city_code', 'city.city_name', 'country.country_code', 'country.country_name')
        ->where('site.id',$id)->get()->first();
		if (!is_object($get_data)) {
			return redirect(route('sites_list'))->with('successMessage', "No Record Found");
			  } 
      return view('Field_Services.sites_view',compact('get_data'));
    }  

    public function edit($id){

         $get_data = DB::table('tbl_sites')
	  ->leftJoin('tbl_country', 'tbl_sites.country', '=', 'tbl_country.id')
	      ->leftJoin('tbl_city', 'tbl_sites.city', '=', 'tbl_city.id')
		  ->select('tbl_sites.*','tbl_country.country_code', 'tbl_country.country_name', 'tbl_city.city_name','tbl_city.id as cityid','tbl_city.city_code')
		  ->where('tbl_sites.id', '=', $id)
		  ->get()->first(); 
		  if (!is_object($get_data)) {
			return redirect(route('sites_list'))->with('successMessage', "No Record Found");
			  } 
       $country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$last_code = $get_data->site_code;
		 $city = CityTypeModel::where('status','=','active')->get(); 
		
        return view('Field_Services.sites',compact('get_data','country','last_code','city'));
    }
	
	 

    public function save(Request $request){
	   $data=new SitesModels;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = SitesModels::find($request->updated_id);         
		 
		    $data->site_code       = $request->site_code;
		    $data->site_name       = $request->site_name;
            $data->address         = $request->address;
            $data->city     	   = $request->city;
            $data->postal_code     = $request->postal_code;
            $data->country         = $request->country;
		    $data->status          = $request->status; 
		    $data->email_id        = $request->email_id; 
		    $data->mobile_no       = $request->mobile_no; 
		    $data->position        = $request->position; 
		    $data->contact_person  = $request->contact_person; 
			$data->company_id      = Session::get('company_id');
            $data->updated_user    = Session::get('user_id');
		    $data->save();

		 return redirect(route('sites_list'))->with('successMessage','Sites Updated Successfully');
	
	   } 
	  else
	   {
			DB::beginTransaction();
			try{    
            
					$data->site_code       = $request->site_code;
					$data->site_name       = $request->site_name;
					$data->address         = $request->address;
					$data->city    		   = $request->city;
					$data->postal_code     = $request->postal_code;
					$data->country         = $request->country;
					$data->status          = $request->status; 
					$data->email_id        = $request->email_id; 
					$data->mobile_no       = $request->mobile_no; 
					$data->position        = $request->position; 
					$data->contact_person  = $request->contact_person; 
					$data->company_id      = Session::get('company_id');
					$data->updated_user    = Session::get('user_id');
					$data->save();
			  
					DB::commit();
					return redirect(route('sites_list'))->with('successMessage','Sites Added Successfully');
            		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('sites_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('sites_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('sites_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
