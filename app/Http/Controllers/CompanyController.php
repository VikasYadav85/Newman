<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CompanyModel;
use App\Models\ManageCodeModel;
use App\Models\CurrencyTypeModel;
use App\Models\CountryTypeModel;
use App\Models\CompanyTypeModel;
use App\Models\CityTypeModel;
use App\Models\MenuModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class CompanyController extends Controller
 {
	

    

   public function company_list_ajax(Request $request)
   { 
   if ($request->ajax()) { 
   $role = login_role_info();
   $current_date=date("Y-m-d");  
   $get_data = DB::table('tbl_company')
			->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')
			->select('tbl_company.*', 'tbl_country.country_code','tbl_country.country_name','tbl_currency_type.currency_name','tbl_currency_type.currency_code')
			 
			 ->orderBy('id', 'DESC')->get();
   //dd($get_data);
   $array_data=array();
   foreach($get_data as $key=>$row){
	
		 $array_data[$key]['company']  			= $row->company_code.' - '. ucfirst($row->company_name);
	   $array_data[$key]['currency'] 	 	    	= ucfirst($row->currency_name);
	   $array_data[$key]['country'] 	 	        = ucfirst($row->country_name); 
	   $array_data[$key]['contact_no'] 	 	        = ucfirst($row->contact_no); 
	   $array_data[$key]['status'] 	 	            = ucfirst($row->status); 
	   $array_data[$key]['id']         		        = $row->id;
   } 
	  //dd($row);

   return Datatables::of($array_data)
   ->addColumn('action', function ($array_data) {
   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  <a class="dropdown-item" href="company_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  <a class="dropdown-item" href="company/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
	
   return $edit_button;
   })
   ->rawColumns(['action'])
   ->make(true);

   }	
	
}

     
	 
   public function add()
	{		
		$result =CompanyModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->company_code;
		  }
		else
		  {
			 $getcode = $result->company_code; 
			 $last_code = ++$getcode;
		  }
	
		$currency = CurrencyTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$city_type =CityTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$company_type =CompanyTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$menus =MenuModel::all()->sortByDesc('id')->where('status', '=', 'active');

		
		return view('Master_Configuration.company',compact('currency','country','company_type','city_type','last_code','menus'));
	}

   public function edit($id)
	{
	
	  $get_data = DB::table('tbl_company')
	  ->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
	      ->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')
		  ->select('tbl_company.*','tbl_country.country_code', 'tbl_country.country_name', 'tbl_city.city_name','tbl_city.id as cityid','tbl_city.city_code')
		  ->where('tbl_company.id', '=', $id)
		  ->get()->first(); 
		  if (!is_object($get_data)) {
			return redirect(route('company_list'))->with('successMessage', "No Record Found");
			  } 
		$menu_array = explode(",",$get_data->menu_id);
		$currency = CurrencyTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$city_type =CityTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$company_type =CompanyTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$menus =MenuModel::all()->sortByDesc('id')->where('status', '=', 'active');
	
	   $last_code = $get_data->company_code;
       return view('Master_Configuration.company',compact('get_data','currency','country','city_type','company_type','last_code','menus','menu_array'));
     }
	
	public function view($id)
	 {    
		//$get_data=CompanyModel::find($id);
		$get_data = DB::table('tbl_company')
		->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_company_type', 'tbl_company.company_type', '=', 'tbl_company_type.id')
		->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')
		
		->select('tbl_company.*', 'tbl_country.country_name','tbl_currency_type.currency_name','tbl_company_type.company_type_name','tbl_company_type.company_type_code','tbl_city.city_name','tbl_city.city_code','tbl_currency_type.currency_code','tbl_country.country_code')
		->where('tbl_company.id', '=', $id)
		
		->first();
		if (!is_object($get_data)) {
			return redirect(route('company_list'))->with('successMessage', "No Record Found");
			  } 
	    return view('Master_Configuration.company_view',compact('get_data'));
     }
  
	public function list()
	 {
		//$get_data = CompanyModel::all()->sortByDesc('id');
		$get_data = DB::table('tbl_company')
		->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		
		->select('tbl_company.*','tbl_country.country_code', 'tbl_country.country_name','tbl_currency_type.currency_name','tbl_currency_type.currency_code')
		->orderBy('id', 'DESC')->get();
	
	    return view('Master_Configuration.company_list',compact('get_data'));
     }
  
    public function save(Request $request)
	 {  
	

		   $logo_image=$request->file('company_logo');
		  // dd($logo_image);
		   if($logo_image)
			 {
			
			  $data=new CompanyModel;
			  $filenameWithExt = $request->file('company_logo')->getClientOriginalName();
			  // Get just filename
			  $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
			  // Get just ext
			  $extension = $request->file('company_logo')->getClientOriginalExtension();
			  //Filename to store
			  $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
			  // Upload Image
			  $path = $request->file('company_logo')->storeAs('public/company', $fileNameToStore);
			 }
		   elseif($request->updated_id !='' && $logo_image == '')
			 {
			   $old_path = CompanyModel::find($request->updated_id);
			   $path= $old_path->company_logo;
			 }
			 
		   else
			{
			$path = '';
			}	 	


		  if($request->updated_id)
			{   
				         
				$data = CompanyModel::find($request->updated_id);
				$data->company_logo=$path;
				$data->company_code=$request->company_code;
				$data->company_name=$request->company_name;
				$data->company_type=$request->company_type;
				$data->currency_id=$request->currency_id;
				$data->address=$request->address;
				$data->city_id=$request->city;
				$data->vat=$request->vat ;
			/* 	$data->moving_average_price = $request->moving_average_price ; */
				$data->company_tin_no=$request->company_tin_no ; 
				$data->country_id=$request->country;
				$data->email_id=$request->email_id;
				$data->contact_no=$request->contact_no;
				$data->pincode=$request->pincode;
				$data->updated_user= Session::get('user_id');
				$data->discount_applied_on = $request->discount_applied_on;
				$data->menu_id=implode(",",$request->menu_activation);			 
				$data->status=$request->status;		
				$data->mob_user=$request->mob_user;			 
				$data->back_user=$request->back_user;			 			 
				$data->comp_user=$request->comp_user;
				$data->current_app_version  = $request->current_app_version;			 
			 
				$data->save();
		
		       return redirect(route('company_list'))->with('successMessage','Company  Updated Successfully');
	
	       }
	     else 
	       { 
			DB::beginTransaction();
			try{
				
				$data->company_logo=$path;
				$data->company_code=$request->company_code;
				$data->company_name=$request->company_name;
				$data->company_type=$request->company_type;  
				$data->currency_id=$request->currency_id;
				$data->address=$request->address;
				$data->city_id=$request->city;
				$data->country_id=$request->country;
				$data->email_id=$request->email_id;
				$data->vat=$request->vat;
				$data->moving_average_price=$request->moving_average_price ;
				$data->company_tin_no=$request->company_tin_no ; 
				$data->contact_no = $request->contact_no;
				$data->pincode=$request->pincode;
				$data->created_user= Session::get('user_id');
				$data->discount_applied_on = $request->discount_applied_on;
				$data->menu_id=implode(",",$request->menu_activation);			 
				$data->status=$request->status;		
				$data->mob_user=$request->mob_user;			 
				$data->back_user=$request->back_user;			 			 
				$data->comp_user=$request->comp_user;	 
				$data->current_app_version  = $request->current_app_version;			 
				$data->save();

				DB::commit();
				return redirect(route('company_list'))->with('successMessage','Company  Added Successfully');
         
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('company_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('company_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('company_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

				
	       }   
     }
	   
	public function imagestore(Request $request)
	 {
		 $image= $request->file('company_logo'); 
		 $imageName =time().'.'.$image->extension();
		 $image->move(public_path('images'),$imageName);

		 $data=new CompanyModel();

	 }
	
	public function get_country($id, $city_id)
	 {	
       
		$get_data=CityTypeModel::get()->sortByDesc('id')->where('country_id','=',$id)->where('status','=','active');
		 
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $cityname)
	      {
			 
			?>
			<option value="<?php echo $cityname->id ?>" <?php if($cityname->id == $city_id) { echo "selected"; } ?> > <?php echo $cityname->city_code." - ".$cityname->city_name ?></option>	
			<?php		
	      }
	    
	 }
    
 }
