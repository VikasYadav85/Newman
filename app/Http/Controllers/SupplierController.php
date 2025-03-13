<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SupplierModel;
use App\Models\CountryTypeModel;
use App\Models\SupplierTypeModel;
use App\Models\CurrencyTypeModel ;
use App\Models\CityTypeModel ;
use App\Models\GLMasterModel;
use App\Models\PaymentTermModel;
use Yajra\Datatables\Datatables;

use App\Models\ManageCodeModel;
use App\Models\LoginDetailsModels;

use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;

class SupplierController extends Controller
 {
   public function list()
	{
		$details = new LoginDetailsModels;
		$login_details=$details->login_details();
		$warehouse=explode(",",$login_details['warehouse_id']);
		$route=explode(",",$login_details['route_id']);
 
		if($login_details['role']==1)
		{
		//$get_data = SupplierModel::all()->sortByDesc('id');
		$get_data = DB::table('tbl_supplier')
		->leftJoin('tbl_country', 'tbl_supplier.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
		->leftJoin('tbl_currency_type', 'tbl_supplier.supplier_currency_id', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')
		->select('tbl_supplier.*', 'tbl_country.country_code' ,'tbl_country.country_name','tbl_currency_type.currency_code','tbl_currency_type.currency_name','tbl_supplier_type.supplier_type_name','tbl_supplier_type.supplier_type_code','tbl_city.city_name')
		->where('tbl_supplier.created_user','=',$login_details['user_id'])
		->orderBy('id', 'DESC')->get();
		}
		else{
			$get_data = DB::table('tbl_supplier')
		->leftJoin('tbl_country', 'tbl_supplier.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
		->leftJoin('tbl_currency_type', 'tbl_supplier.supplier_currency_id', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')
		->select('tbl_supplier.*', 'tbl_country.country_code' ,'tbl_country.country_name','tbl_currency_type.currency_code','tbl_currency_type.currency_name','tbl_supplier_type.supplier_type_name','tbl_supplier_type.supplier_type_code','tbl_city.city_name')
		
		->orderBy('id', 'DESC')->get();
			
		}
		return view('Master_Configuration.supplier_list',compact('get_data'));
	 }


	 public function ajax_list(Request $request)
	 {
		    ini_set('memory_limit',-1); 
			
			if ($request->ajax())
			 {
				
				$details = new LoginDetailsModels;
				$login_details=$details->login_details();
				$warehouse=explode(",",$login_details['warehouse_id']);
				$route=explode(",",$login_details['route_id']);
				$role = login_role_info();	
				 
			 if($role->user_id==1)
			  {	 
				$get_data = DB::table('tbl_supplier')
					->leftJoin('tbl_country', 'tbl_supplier.country_id', '=', 'tbl_country.id')
					->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
					->leftJoin('tbl_currency_type', 'tbl_supplier.supplier_currency_id', '=', 'tbl_currency_type.id')
					->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')
					//->leftJoin('tbl_warehouse', 'tbl_supplier.warehouse_id', '=', 'tbl_warehouse.id')
					->select('tbl_supplier.*', 'tbl_country.country_code' ,'tbl_country.country_name','tbl_currency_type.currency_code','tbl_currency_type.currency_name','tbl_supplier_type.supplier_type_name','tbl_supplier_type.supplier_type_code','tbl_city.city_name')
				    ->where('tbl_supplier.created_user','=',$role->user_id)
				    ->orderBy('id', 'DESC')
				    ->get();
		   	  }
			 else
			  {

				if($role->is_route_access == 1)
				 {	 
					$get_data = DB::table('tbl_supplier')
						->leftJoin('tbl_country', 'tbl_supplier.country_id', '=', 'tbl_country.id')
						->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
					//	->leftJoin('tbl_warehouse', 'tbl_supplier.warehouse_id', '=', 'tbl_warehouse.id')
						->leftJoin('tbl_currency_type', 'tbl_supplier.supplier_currency_id', '=', 'tbl_currency_type.id')
						->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')
					    ->select('tbl_supplier.*',/* 'tbl_warehouse.warehouse_name', */ 'tbl_country.country_code' ,'tbl_country.country_name','tbl_currency_type.currency_code','tbl_currency_type.currency_name','tbl_supplier_type.supplier_type_name','tbl_supplier_type.supplier_type_code','tbl_city.city_name')			
						->whereIn('tbl_supplier.warehouse_id',explode(',', $role->warehouse_id))
                	    ->orderBy('id', 'DESC')
					    ->get();

				 }
				else
				 {
					$get_data = DB::table('tbl_supplier')
						->leftJoin('tbl_country', 'tbl_supplier.country_id', '=', 'tbl_country.id')
						->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
						->leftJoin('tbl_currency_type', 'tbl_supplier.supplier_currency_id', '=', 'tbl_currency_type.id')
						->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')
						//->leftJoin('tbl_warehouse', 'tbl_supplier.warehouse_id', '=', 'tbl_warehouse.id')
                        ->select('tbl_supplier.*', 'tbl_country.country_code' ,/* 'tbl_warehouse.warehouse_name', */'tbl_country.country_name','tbl_currency_type.currency_code','tbl_currency_type.currency_name','tbl_supplier_type.supplier_type_name','tbl_supplier_type.supplier_type_code','tbl_city.city_name')			
					    ->orderBy('id', 'DESC')
					    ->get(); 
				 } 
		     }
                  
			 $warehouse_stock=array();
			 foreach($get_data as $key=>$get_filter)
			  {
				     
				   $warehouse_stock[$key]['supplier_type']        = $get_filter->supplier_type_name;
				   $warehouse_stock[$key]['supplier']        = ucfirst($get_filter->supplier_name);
				//   $warehouse_stock[$key]['warehouse_id']    = $get_filter->warehouse_name;
				   $warehouse_stock[$key]['supplier_currency']  =ucfirst($get_filter->currency_name);
				   $warehouse_stock[$key]['country']        = ucfirst($get_filter->country_name);
				   $warehouse_stock[$key]['status']         = $get_filter->status;
				   $warehouse_stock[$key]['id']             = $get_filter->id;
   
			 }  
		   return Datatables::of($warehouse_stock)
			   ->addColumn('action', function ($warehouse_stock) {
				   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="supplier/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="supplier_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
				   
				   return $edit_button;  
			   })
		   ->rawColumns(['action'])
		   ->make(true);
		   }
	 }
	
    public function view($id)
	 {    
		//$get_data=SupplierModel::find($id);
		$get_data = DB::table('tbl_supplier')
		->leftJoin('tbl_country', 'tbl_supplier.country_id', '=', 'tbl_country.id')
		->leftJoin('tbl_currency_type', 'tbl_supplier.supplier_currency_id', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
		->leftJoin('tbl_payment_term', 'tbl_supplier.payment_term', '=', 'tbl_payment_term.id')
		->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')
		
		->select('tbl_supplier.*', 'tbl_country.country_code' ,'tbl_country.country_name','tbl_currency_type.currency_name','tbl_currency_type.currency_code','tbl_payment_term.payment_code','tbl_payment_term.payment_term','tbl_supplier_type.supplier_type_name' ,'tbl_supplier_type.supplier_type_code','tbl_city.city_name','tbl_city.city_code')
		->where('tbl_supplier.id', '=' ,$id)
		->first();
	 
		if (!is_object($get_data)) {
			return redirect(route('supplier_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Master_Configuration.supplier_view',compact('get_data'));
	 }
	
	public function add()
	 {
		
		$result = SupplierModel::select('id','supplier_code')
		->orderByDesc('id')
		->first();


		// $result =SupplierModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->supplier_code;
		  }
		else
		  {
			$getcode = $result->supplier_code; 
			$last_code = ++$getcode;
		  } 
			$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$currency =CurrencyTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$payment_term =PaymentTermModel::all()->sortByDesc('id')->where('status', '=', 'active');
			
			return view('Master_Configuration.supplier',compact('country','currency','payment_term','last_code','supliertype'));
	}
	
   public function edit($id)
	{
		$get_data=SupplierModel::find($id);
		if (!is_object($get_data)) {
			return redirect(route('supplier_list'))->with('successMessage', "No Record Found");
			  } 
		$currency =CurrencyTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$city= CityTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$payment_term =PaymentTermModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$last_code = $get_data->supplier_code;
		$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		// dd($currency);
		return view('Master_Configuration.supplier',compact('get_data','currency','country','city','payment_term','last_code','supliertype'));
	}
	
   public function save(Request $request)
	{	
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();

		$data=new SupplierModel;			
		if($request->updated_id) 
		  {			
			$data = SupplierModel::find($request->updated_id);		
			$data->supplier_type_id=$request->supplier_type;
			$data->supplier_code=$request->supplier_code;
			$data->supplier_name=$request->supplier_name;
			$data->tin_number=$request->tin_number;
			$data->credit_days=$request->credit_days;
			$data->supplier_currency_id=$request->supplier_currency;
			$data->payment_term=$request->payment_term;
			$data->country_id=$request->country;
			$data->city_id=$request->city;
			$data->address=$request->address;
			$data->email_id=$request->email_id;
			$data->contact_number=$request->contact_number;
			$data->bank_account_number1=$request->bank_account_number1;
			$data->bank_account_number2=$request->bank_account_number2;
			$data->bank_branch=$request->bank_branch;
			$data->bank_name=$request->bank_name;
			$data->bank_address=$request->bank_address;
			$data->bank_code=$request->bank_code;
			$data->erp_material_code=$request->erp_material_code;
			$data->tin_no=$request->tin_no;
			 $data->updated_user= Session::get('user_id');
			$data->company_id= Session::get('company_id');
			$data->status=$request->status;
			$data->save();
			return redirect(route('supplier_list'))->with('successMessage','Supplier Updated Successfully');
	
		 } else
			 {
				DB::beginTransaction();
		       try{
				
				$data->supplier_type_id=$request->supplier_type;
				$data->supplier_code=$request->supplier_code;
				$data->supplier_name=$request->supplier_name;
				$data->tin_number=$request->tin_number;
				$data->supplier_currency_id=$request->supplier_currency;
				$data->payment_term=$request->payment_term;
				$data->country_id=$request->country;
				$data->city_id=$request->city;
				$data->address=$request->address;
				$data->email_id=$request->email_id;
				$data->contact_number=$request->contact_number;
				$data->bank_account_number1=$request->bank_account_number1;
				$data->bank_account_number2=$request->bank_account_number2;
				$data->bank_branch=$request->bank_branch;
				$data->bank_name=$request->bank_name;
				$data->bank_address=$request->bank_address;
				$data->bank_code=$request->bank_code;
				$data->erp_material_code=$request->erp_material_code;
				$data->tin_no=$request->tin_no;
				$data->created_user= Session::get('user_id');
				$data->company_id= Session::get('company_id');
				$data->status=$request->status;
				$data->save();

				$result = GLMasterModel::where('account_group', 2)->get()->sortByDesc('id')->first();  
					if($result=='') 
					{
						$getcode = DB::table('tbl_account_group as group')
						->select('group.group_code')->where('group.id','=',1)->get();  
						$last_code = $getcode[0]->group_code; 
						}
				else
					{
						$getcode = $result->gl_code;  
						$last_code = ++$getcode;    
						
					}  
				
	
			$gldata=new GLMasterModel; 
			$gldata->gl_code=$last_code;
			$gldata->gl_name=$data->supplier_name;
			$gldata->account_group=2;
			$gldata->account_division=1; 
			$gldata->account_sub_group=34;
			$gldata->gl_type=2;
			$gldata->general_ledger=0; 
			$gldata->budget_check=0; 
			
			$gldata->created_user= Session::get('user_id');
			$gldata->company_id=$login_user->company_id; 
				$customer = new SupplierModel; 
				$customer = SupplierModel::where("id",$data->id)->update(['gl_code'=> $last_code]);
				$gldata->supplier_gl=$data->id;
			 

			$gldata->save();

			DB::commit();
			return redirect(route('supplier_list'))->with('successMessage','Supplier Added Successfully');
	
			}

			catch (\Exception $exception)
			 {
				DD($exception); 
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('supplier_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('supplier_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('supplier_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
 
	   }	
    	
	 }
    public function get_country($id, $city_id)
	 {	
           //dd($city_id);	 
		$get_data=CityTypeModel::all()->sortByDesc('id')->where('country_id', '=', $id)->where('status', '=', 'active');
		 //dd($get_data);
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $cityname)
		  {
			?>
			<option value="<?php echo $cityname->id ?>" <?php if($cityname->id == $city_id) { echo "selected"; } ?> ><?php echo  $cityname->city_name ?></option>	   
			<?php       
		  }
			
	 }
 }
