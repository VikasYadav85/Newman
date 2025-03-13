<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CustomerModel;
use App\Models\RouteModel;
use App\Models\ManageCodeModel;
use App\Models\CustomerHistoryModel;
use App\Models\CountryTypeModel;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use Yajra\Datatables\Datatables;
use App\Models\TradingCenterModel;
use App\Models\CustomerCategoryModel;
use App\Models\CustomerTypeModel;
use App\Models\PaymentTermModel;
use App\Models\WarehouseModel;
use App\Models\CityTypeModel;
use App\Models\GLMasterModel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;

class CustomerController extends Controller
 {
   public function add()
	{
		$role=login_role_info();
	    $result = DB::table('tbl_customer')
		  ->select('tbl_customer.*')->get()->sortByDesc('id')->first();
	   
	  if($result=='')
		{
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->customer_code;
		}
	  else
		{
			 $getcode = $result->customer_code; 
			 $last_code = ++$getcode;
		}
	
		
		$country_id =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$subregion =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$gl_revenu =GLMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('id',[204]); 
	 
		$customer_category =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$customer_type =CustomerTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$payment_term =PaymentTermModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('condition','Sales');
		if($role->is_route_access==1)
		{
		    $route =RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id))->orderByDesc('id')->get();
		}
		else{
			$route =RouteModel::where('status', '=', 'active')->orderByDesc('id')->get();
		}
		 
		return view('Master_Configuration.customer',compact('gl_revenu','country_id','region','subregion','customer_category','customer_type','payment_term','last_code','route'));
	 }
	
	public function edit($id)
	 {
		$role=login_role_info(); 
		$distribure_name='';

		$get_data=CustomerModel::find($id);
         
		if (!is_object($get_data)) {
			return redirect(route('customer_list'))->with('successMessage', "No Record Found");
	  }  
		if($get_data->customer_category=='17')
		{
		$distributer=CustomerModel::where('id',$get_data->distributor)->where('customer_type',2)->first();
		if(is_object($distributer))
		{
		$distribure_name= $distributer->customer_code.'-'.$distributer->customer_name; 
		}
		}
	   
		$city_id= CityTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$country_id =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$subregion =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$customer_category =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$customer_type =CustomerTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$payment_term =PaymentTermModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('condition','Sales');	
		if($role->is_route_access==1)
		{
		    $route =RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id))->get();
		}
		else{
			$route =RouteModel::where('status', '=', 'active')->get();
		}	
		 	
		$gl_revenu =GLMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('id',[204]); 
         
		$last_code = $get_data->customer_code;
		 
	    return view('Master_Configuration.customer',compact('distribure_name','gl_revenu','get_data','city_id','country_id','region','subregion','customer_category','customer_type','payment_term','last_code','route'));
	 }
		
	public function view($id)
	 {   
 
		$distribure_name='';
		$get_data=CustomerModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('customer_list'))->with('successMessage', "No Record Found");
	  }  

		if($get_data->customer_category=='17')
		{
		$distributer=CustomerModel::where('id',$get_data->distributor)->where('customer_type',2)->first();
		if(is_object($distributer))
		{
		$distribure_name= $distributer->customer_code.'-'.$distributer->customer_name; 
		}
		}
		$get_data = DB::table('tbl_customer')
		->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')

		->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
		->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
		
		->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
		->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
		->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
		
		->leftJoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
		->leftJoin('tbl_gl_master', 'tbl_customer.revenu_gl', '=', 'tbl_gl_master.id')
		
	    ->select('tbl_customer.*', 'tbl_country.country_code','tbl_country.country_name','tbl_region.region_code','tbl_region.region_name','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_payment_term.payment_code','tbl_payment_term.payment_term','tbl_customer_category.customer_category_code','tbl_customer_category.customer_category_name','tbl_customer_type.customer_type_name','tbl_customer_type.customer_type_code','tbl_city.city_name','tbl_city.city_code','tbl_route.route_name','tbl_route.route_code','tbl_trading_center.trading_name','tbl_trading_center.trading_center_code','tbl_gl_master.gl_code','tbl_gl_master.gl_name')
	    ->where('tbl_customer.id', '=', $id)
		->first();
	    // dd($distribure_name);

	     return view('Master_Configuration.customer_view',compact('get_data','distribure_name'));
	 }
	
    public function list()
     { 
  
		$role=login_role_info();
       
		if($role->is_route_access==1)
		  {
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			   
		  }
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 
		  }
   
			return view('Master_Configuration.customer_list',compact('route'));
	 }
	
    public function save(Request $request)
	 { 
		 
		$current=Carbon::now();
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		
		if($request->customer_type=='2'){
		 $region_imp=implode(",",$request->c_region);
		 $sub_region_imp=implode(",",$request->sub_region); 
		}
		 $credit=0;
		if($request->credit_days==null)
		{
			$credit=0;
		}
		else{
			$credit=$request->credit_days;
		}
		$data=new CustomerModel; 
		if($request->updated_id) 
		  {

 
			DB::beginTransaction();
			try{
			$data = CustomerModel::find($request->updated_id);
			$data->customer_type=$request->customer_type;
			$data->customer_category=$request->customer_category;
			$data->customer_code=$request->customer_code;
			$data->customer_name=$request->customer_name;
			$data->tin_no=$request->tin_no;
			
			$data->address=$request->address;
			$data->city_id=$request->city;
			$data->country_id=$request->country;
			$data->email=$request->email;
			$data->contact_no=$request->contact_no;
			$data->payment_term=$request->payment_term;
			$data->owner_name=$request->owner_name;
			$data->efris_category=$request->efris_category; 
			$data->created_by_salesman= 0;
			$data->credit_limit=$request->credit_limit;
			$data->extra_credit_percentage=$request->extra_credit_percentage;
			$data->credit_days=$credit;
			if($request->customer_type == 2)
			 {
				$data->region               =$region_imp;
				$data->sub_region           =$sub_region_imp;
				$data->trading_center_id    =$request->trading_center;
			    $data->route_id             =$request->route;
			 }
			elseif($request->customer_type == 3)
			 {
				$data->trading_center_id        ="";
			    $data->route_id                 ="";
				$data->region                   ="";
				$data->sub_region               ="";
			 } 
			else
			 {
				$data->region               =$request->region;
				$data->trading_center_id    =$request->trading_center;
			    $data->route_id             =$request->route;
				$data->sub_region           =$request->sub_region;

			 }
			// $data->trading_center_id=$request->trading_center;
			// $data->route_id=$request->route;
			$data->bank_account_name1=$request->bank_account_name1;
			$data->bank_account_number1=$request->bank_account_number1;
			$data->bank_branch1=$request->bank_branch1;
			$data->bank_account_name2=$request->bank_account_name2;
			$data->bank_account_number2=$request->bank_account_number2;
			$data->bank_branch2=$request->bank_branch2;
			$data->customer_code=$request->customer_code;
			$data->customer_name=$request->customer_name;
			$data->tin_no=$request->tin_no;
			$data->created_by_salesman= 0;
			$data->latitude=$request->latitude;
			$data->longitude=$request->longitude;
			$data->thresold_frequency=$request->thresold_frequency;
			$data->erp_customer=$request->erp_customer;
			$data->credit_balance=$request->credit_balance;
			$data->company_id= Session::get('company_id');
			$data->updated_user= Session::get('user_id');
			// $data->revenu_gl=$request->revenu_gl;
            $data->status=$request->status;
            $data->efris_posted= '1';
			$data->save();
              
	/* 		 CustomerHistoryModel::insert([
				'customer_id'                   => $data->id,
				'customer_type'                 => $data->customer_type,
				'customer_category'             => $data->customer_category,
				'distributor'                   => $data->distributor,
				'customer_code'                 => $data->customer_code,
				'customer_name'                 => $data->customer_name,
				'tin_no'                        => $data->tin_no,
				'address'                       => $data->address,
				'trading_center_id'             => $data->trading_center_id,
				'route_id'                      => $data->route_id,
				'city_id'                       => $data->city_id,
				'email'                         => $data->email,
				'contact_no'                    => $data->contact_no,
				'payment_term'                  => $data->payment_term,
				'owner_name'                    => $data->owner_name,
				'credit_limit'                  => $data->credit_limit,
				'credit_days'                   => $data->credit_days,
				'region'                        => $data->region,
				'sub_region'                    => $data->sub_region,
				'bank_account_name1'            => $data->bank_account_name1,
				'bank_account_number1'          => $data->bank_account_number1,
				'bank_branch1'                  => $data->bank_branch1,
				'bank_account_name2'            => $data->bank_account_name2,
				'bank_account_number2'          => $data->bank_account_number2,
				'bank_branch2'                  => $data->bank_branch2,
				'latitude'                      => $data->latitude,
				'longitude'                     => $data->longitude,
				'thresold_frequency'            => $data->thresold_frequency,
				'erp_customer'                  => $data->erp_customer,
				'company_id'                    => $data->company_id,
				'country_id'                    => $data->country_id,
				'credit_balance'                => $data->credit_balance,
				'updated_user'                  => $data->updated_user,
				'revenu_gl'                     => $data->revenu_gl,
				'efris_category'                => $data->efris_category,
				'efris_posted'                  => $data->efris_posted,
				'created_by_salesman'           => $data->created_by_salesman,
				'salesman_id_for_mobile'        => $data->salesman_id_for_mobile,
				'distributor_id_for_mobile'     => $data->distributor_id_for_mobile,
				'warehouse_for_mobile'          => $data->warehouse_for_mobile,
				'language_for_mobile'           => $data->language_for_mobile,
				'status'                        => $data->status,
				'updated_at'                    => $current,
				 
			]);  */  
                
				  DB::commit();
				return ajax_response(true, [],'', "Customer Updated Successfully", $this->success);
			  
		}catch (\Exception $exception) {
			DB::rollback(); 
			return ajax_response(false, [],'', "something went wrong, please try again", $this->unauthorized);
		}catch (\Throwable $exception) {
			DB::rollback();
			return ajax_response(false, [],'', "something went wrong, please try again", $this->unauthorized);
		}
		 
		  } 
		else 
		  {

			$result = DB::table('tbl_customer')
		          ->select('tbl_customer.*')->get()->sortByDesc('id')->first();
	   
			if($result=='')
				{
					$getcode = ManageCodeModel::where('id', 1)->first();
					$last_code1 = $getcode->customer_code;
				}
			else
				{
					$getcode = $result->customer_code; 
					$last_code1 = ++$getcode;
				}
			DB::beginTransaction();
		try{

			if($request->tin_no==''){
				$all_ready_tin=$request->tin_no;
			}else{
				
				$all_ready_tin = CustomerModel::where('tin_no', '=', $request->tin_no)->first();
			}
			
			 
			if($all_ready_tin==''){
			   
			$data->customer_type            =$request->customer_type;
			$data->customer_category        =$request->customer_category;
			$data->distributor              =$request->distributor;
			$data->customer_code            =$last_code1;
			$data->customer_name            =$request->customer_name;
			$data->tin_no                   =$request->tin_no;
			$data->address                  =$request->address;
						
			$data->city_id                  =$request->city;
			$data->email                    =$request->email;
			$data->contact_no               =$request->contact_no;
			$data->payment_term             =$request->payment_term;
			$data->owner_name               =$request->owner_name;
			$data->credit_limit             =$request->credit_limit;
			$data->extra_credit_percentage  =$request->extra_credit_percentage;
			$data->credit_days              =$credit;
			if($request->customer_type == 2)
			 {
				$data->region               =$region_imp;
				$data->sub_region           =$sub_region_imp;
				$data->trading_center_id    =$request->trading_center;
			    $data->route_id             =$request->route;
			 }
			elseif($request->customer_type == 3)
			 {
				$data->trading_center_id        ="";
			    $data->route_id                 ="";
				$data->region                   ="";
				$data->sub_region               ="";
			 } 
			else
			 {
				$data->region               =$request->region;
				$data->trading_center_id    =$request->trading_center;
			    $data->route_id             =$request->route;
				$data->sub_region           =$request->sub_region;

			 }
			  
			$data->bank_account_name1       =$request->bank_account_name1;
			$data->bank_account_number1     =$request->bank_account_number1;
			$data->bank_branch1             =$request->bank_branch1;
			$data->bank_account_name2       =$request->bank_account_name2;
			$data->bank_account_number2     =$request->bank_account_number2;
			$data->bank_branch2             =$request->bank_branch2;
			$data->customer_code            =$request->customer_code;
			$data->customer_name            =$request->customer_name;
			$data->tin_no                   =$request->tin_no;
			$data->latitude                 =$request->latitude;           
			$data->longitude                =$request->longitude;
			$data->thresold_frequency       =$request->thresold_frequency;
			$data->erp_customer             =$request->erp_customer;
			$data->company_id               = Session::get('company_id');
			$data->country_id               =$request->country;
			$data->credit_balance           =$request->credit_balance;
			$data->created_user             = Session::get('user_id');
			$data->revenu_gl                =$request->revenu_gl; 
			$data->efris_category           =$request->efris_category; 
			$data->status                   =$request->status;
			$data->save();
 
			/* CustomerHistoryModel::insert([
				'customer_id'                   => $data->id,
                'customer_type'                 => $data->customer_type,
				'customer_category'             => $data->customer_category,
				'distributor'                   => $data->distributor,
				'customer_code'                 => $data->customer_code,
				'customer_name'                 => $data->customer_name,
				'tin_no'                        => $data->tin_no,
				'address'                       => $data->address,
				'trading_center_id'             => $data->trading_center_id,
				'route_id'                      => $data->route_id,
				'city_id'                       => $data->city_id,
				'email'                         => $data->email,
				'contact_no'                    => $data->contact_no,
				'payment_term'                  => $data->payment_term,
				'owner_name'                    => $data->owner_name,
				'credit_limit'                  => $data->credit_limit,
				'credit_days'                   => $data->credit_days,
				'region'                        => $data->region,
				'sub_region'                    => $data->sub_region,
				'bank_account_name1'            => $data->bank_account_name1,
				'bank_account_number1'          => $data->bank_account_number1,
				'bank_branch1'                  => $data->bank_branch1,
				'bank_account_name2'            => $data->bank_account_name2,
				'bank_account_number2'          => $data->bank_account_number2,
				'bank_branch2'                  => $data->bank_branch2,
				'latitude'                      => $data->latitude,
				'longitude'                     => $data->longitude,
				'thresold_frequency'            => $data->thresold_frequency,
				'erp_customer'                  => $data->erp_customer,
				'company_id'                    => $data->company_id,
				'country_id'                    => $data->country_id,
				'credit_balance'                => $data->credit_balance,
				'created_user'                  => $data->created_user,
				'revenu_gl'                     => $data->revenu_gl,
				'efris_category'                => $data->efris_category,
				'status'                        => $data->status,
				'created_at'                    => $current,
			 ]);
 */
		}
		else{
			return ajax_response(false, [],'', " tin number already exists", $this->unauthorized);
		}
		
			$result = GLMasterModel::where('account_group', 1)->get()->sortByDesc('id')->first();  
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
			$gldata->gl_name=$data->customer_name;
			$gldata->account_group=1;
			$gldata->account_sub_group=26;
			$gldata->gl_type=2;
			$gldata->general_ledger=0; 
			$gldata->budget_check=0; 
			
			$gldata->created_user= Session::get('user_id');
			$gldata->company_id=$login_user->company_id; 
			$customer = new CustomerModel; 
			$customer = CustomerModel::where("id",$data->id)->update(['gl_code'=> $last_code]);
			$gldata->customer_gl=$data->id;
			$gldata->save();
            $day=Carbon::now()->format('D');

		if(isset($data->route_id))	{

			$journey_plan=DB::table('tbl_route_visit_plan_header')
			    ->where('tbl_route_visit_plan_header.route_id','=',$data->route_id)
			    ->first();

			 if(isset($journey_plan->id)){
				$insert_data =array(); 
				$insert_data['customer_id'] = $data->id;
				$insert_data['header_id']   = $journey_plan->id;
               
				if($day=='Mon'){
				    $insert_data['mon'] =1; 
				}
				else if($day=='Tue'){
					$insert_data['tue'] =1;
				}
				else if($day=='Wed'){
					$insert_data['wed'] =1;
				}
				else if($day=='Thu'){
					$insert_data['thu'] =1;
				}
				else if($day=='Fri'){
					$insert_data['fri'] =1;
				}
				else if($day=='Sat'){
					$insert_data['sat'] =1;
				}else{
					$insert_data['sun'] =1;
                }

			  DB::table('tbl_route_visit_plan_details')->insert($insert_data);
			}	
		}

		   
	 
              DB::commit();
			 return ajax_response(true, [],'', "Customer added successfully", $this->success);
		  
			}catch (\Exception $exception) {
				DB::rollback(); 
				if ($exception->getCode() == 23000)
				{
				   return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
				}
			   else
				{
					return ajax_response(false, [],'', "something went wrong, please try again", $this->unauthorized);

				}

			}catch (\Throwable $exception) {
				DB::rollback();
				return ajax_response(false, [],'', "something went wrong, please try again", $this->unauthorized);
			}
		}
	 }
	
	public function get_country($id, $city_id)
	 {
		 
		$get_data=CityTypeModel::all()->sortByDesc('id')->where('country_id', '=', $id)->where('status', '=', 'active');
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $cityname)
		  {
			?>
			<option value="<?php echo $cityname->id ?>" <?php if($cityname->id == $city_id) { echo "selected"; } ?> ><?php echo $cityname->city_code." - ".ucfirst($cityname->city_name) ?></option>	
			<?php		
		  }
		
	 }
	public function get_region($id)
	 {
		 
	  /*  $get_data= DB::table('tbl_route')
		  ->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
		  ->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
		  ->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
		  ->select('tbl_warehouse.region as region_id','tbl_warehouse.sub_region as sub_region_id','tbl_region.region_code','tbl_region.region_name','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name')
		  ->where('tbl_route.id', '=', $id)
		  ->get()->all(); */
		  $get_data= DB::table('tbl_route')
		  ->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
		  ->leftJoin('tbl_region', 'tbl_route.region_id', '=', 'tbl_region.id')
		  ->leftJoin('tbl_sub_region', 'tbl_route.sub_region_id', '=', 'tbl_sub_region.id')
		  ->select('tbl_route.region_id as region_id','tbl_route.sub_region_id as sub_region_id','tbl_region.region_code','tbl_region.region_name','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name')
		  ->where('tbl_route.id', '=', $id)
		  ->get()->all();
		//dd($get_data);
		 $count= count($get_data);
		 if($count>0)
		   {	
		     echo $get_data[0]->region_id.'-'.$get_data[0]->sub_region_id.'-'.$get_data[0]->region_code.'-'.$get_data[0]->region_name.'-'.$get_data[0]->sub_region_code.'-'.$get_data[0]->sub_region_name; 
		   }
		else
		  {
			echo $count;
		  }
		
      }
	 
	
	public function get_trading($id1, $trading_id)
	 {
	
		$get_data=TradingCenterModel::all()->sortByDesc('id')->where('route_id', '=', $id1)->where('status', '=', 'active');
		//dd($get_data);
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $trading)
		  {
			?>
			<option value="<?php echo $trading->id ?>" <?php if($trading->id == $trading_id) { 
			echo "selected"; } ?> ><?php echo $trading->trading_center_code." - ".$trading->trading_name; ?></option>	
			<?php		
		  }
			//dd($trading->trading_center_code);			
			//return response()->json($get_data);
	
	 }
		
	public function get_customer_category($id, $customer_category_id)
	 {		 
		$get_data=CustomerCategoryModel::all()->sortByDesc('id')->where('customer_type_id', '=', $id)->where('status', '=', 'active');
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $cityname)
	      {
			?>
			<option value="<?php echo $cityname->id ?>" <?php if($cityname->id == $customer_category_id) { echo "selected"; } ?> ><?php echo $cityname->customer_category_code." - ".$cityname->customer_category_name ?></option>	
			<?php		
		  }
	  }

 public function get_customer_subregion($customer_region,$customer_subregion)
	{
		//dd($customer_region , $customer_subregion);
		$region_ids = explode(",",$customer_region);  
		$subregions=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
		$sub = explode(",",$customer_subregion);  
		//dd($sub);
		?> 
		<?php
		foreach($subregions as $subregionname)
		  {
			?>
			   <option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id ==in_array($subregionname->id,$sub)) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
        	<?php		
		  } 
	}
	  
	 
   public function customer_list_ajax(Request $request)
    	{ 
		if ($request->ajax()) { 
		$role = login_role_info();
		$current_date=date("Y-m-d");  
		 if($role->is_route_access==1){ 
			$get_data = DB::select("SELECT master_customer.id, master_customer.customer_code,
			master_customer.customer_name,master_customer.contact_no,master_customer.address,master_customer.status,
			routes.route_code,routes.route_name ,
			cust_type.customer_type_code,cust_type.customer_type_name,
			s_region.sub_region_name,region.region_name ,
			trd.trading_name as city_name,trd.trading_center_code as city_code,
			cust_category.customer_category_name 
	
			FROM tbl_customer as master_customer		
			LEFT JOIN tbl_route as routes on master_customer.route_id=routes.id
			LEFT JOIN tbl_customer_type as cust_type on master_customer.customer_type=cust_type.id	
			LEFT JOIN tbl_customer_category as cust_category on master_customer.customer_category=cust_category.id
			LEFT JOIN tbl_sub_region as s_region on master_customer.sub_region=s_region.id	
			LEFT JOIN tbl_region as region on master_customer.region=region.id
			LEFT JOIN tbl_city as city on master_customer.city_id=city.id
			LEFT JOIN tbl_trading_center as trd on master_customer.trading_center_id=trd.id
			WHERE master_customer.id AND master_customer.id != 1  ORDER BY id DESC ");

	  	}

		else {

		$get_data = DB::select("SELECT master_customer.id, master_customer.customer_code,
		master_customer.customer_name,master_customer.contact_no,master_customer.address,master_customer.status,
		routes.route_code,routes.route_name ,
		cust_type.customer_type_code,cust_type.customer_type_name,
		s_region.sub_region_name,region.region_name ,
		trd.trading_name as city_name,trd.trading_center_code as city_code,master_customer.efris_posted,
		cust_category.customer_category_name 

		FROM tbl_customer as master_customer		
		LEFT JOIN tbl_route as routes on master_customer.route_id=routes.id
		LEFT JOIN tbl_customer_type as cust_type on master_customer.customer_type=cust_type.id	
		LEFT JOIN tbl_customer_category as cust_category on master_customer.customer_category=cust_category.id
		LEFT JOIN tbl_sub_region as s_region on master_customer.sub_region=s_region.id	
		LEFT JOIN tbl_region as region on master_customer.region=region.id
		LEFT JOIN tbl_city as city on master_customer.city_id=city.id
		LEFT JOIN tbl_trading_center as trd on master_customer.trading_center_id=trd.id
		WHERE master_customer.id AND master_customer.id != 1  ORDER BY id DESC "); 
		} 
		//dd($get_data);
		$array_data=array();
		foreach($get_data as $key=>$row){
		 
		  	$array_data[$key]['customer_code']  			= $row->customer_code;
			$array_data[$key]['customer_name'] 	 	    	= ucfirst($row->customer_name);
			$array_data[$key]['customer_type_name'] 	 	        = ucfirst($row->customer_type_name);
		//	$array_data[$key]['address'] 	 	            = ucfirst($row->address);
			$array_data[$key]['customer_category_name'] 	 	        = ucfirst($row->customer_category_name);
			$array_data[$key]['route_name'] 	    = ucfirst($row->route_name);
			//$array_data[$key]['sub_region_name'] 	 	    = ucfirst($row->sub_region_name);
		/* 	$array_data[$key]['efris_posted'] 	 	        = ucfirst($row->efris_posted); */
			$array_data[$key]['contact_no'] 	 	            = $row->contact_no; 
			$array_data[$key]['city_name'] 	= ucfirst($row->city_name); 
			$array_data[$key]['status'] 	 	            = ucfirst($row->status); 
			$array_data[$key]['id']         		        = $row->id;
		} 
		   //dd($row);

		return Datatables::of($array_data)
		->addColumn('action', function ($array_data) {
		$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
		<a class="dropdown-item" href="customer/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
		<a class="dropdown-item" href="customer_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
		// if($array_data['efris_posted']=='0' && $array_data['status']=='Active'){
		// 	$edit_button .='<a class="dropdown-item" href="efris_customer_details/' .$array_data['id']. '"><i class="fas fa-sync"  aria-hidden="true"> Sync</i> </a> ';
		//   } 
		return $edit_button;
		})
		->rawColumns(['action'])
		->make(true);

		}	
		 
    }

	 public function efris_customer_details($id)
	{ 
		$get_customer = DB::table('tbl_customer')
		   ->select('tbl_customer.*')
	    ->where('tbl_customer.id', '=', $id)
		->first();
		 //dd($get_customer);
		if($get_customer->efris_category=='1'){
		$custmer_Upload =array("tin" => "$get_customer->tin_no");
	   // dd($custmer_Upload);
		$result =  $this->make_post('T119', $custmer_Upload);  
				//dd($result);
		$resp = json_decode($result); 
		//dd($resp->{'taxpayer'});
		if($resp && $resp->{'taxpayer'} ){
			$string =  $resp->{'taxpayer'} ; 
			if(strcmp(strtoupper($get_customer->customer_name),strtoupper($string->{'legalName'}))==0){
			//dd($string);
			DB::table('tbl_customer')
			->where('tbl_customer.id', $id)
			->update([
				'efris_posted'=> '1'
				]);
				return redirect(route('customer_list'))->with('successMessage','Customer added successfully');
			}else
			{
			  $error_store=array
			  (
			   'enterface_code'     => 'T119',
			   'error_massege'      => $result,
			   'tin_no'             => '1015520022',
			  );
				 DB::table('tbl_efris_log_dashboard')->insert($error_store);  
				return redirect(route('customer_list'))->with('alertMessage', 'Customer Name not valid');
			} 
			   }else
			   {
				 $error_store=array
				 (
				  'enterface_code'     => 'T119',
				  'error_massege'      => $result,
				  'tin_no'             => '1015520022',
				 );
					DB::table('tbl_efris_log_dashboard')->insert($error_store);  
				   return redirect(route('customer_list'))->with('alertMessage', 'Customer Tin Number not valid');
			   } 
			}
			if($get_customer->efris_category=='3'){
				$custmer_Upload =array("tin"=> "$get_customer->tin_no");
			  // dd($custmer_Upload);
				$result =  $this->make_post('T119', $custmer_Upload);  
					//	dd($result);
				$resp = json_decode($result); 
				//dd($resp->{'taxpayer'});
				if($resp && $resp->{'taxpayer'}){
					$string = $resp->{'taxpayer'} ;
					if(strcmp(strtoupper($get_customer->customer_name),strtoupper($string->{'legalName'}))==0){
					DB::table('tbl_customer')
					->where('tbl_customer.id', $id)
					->update([
						'efris_posted'=> '1'
						]);
						return redirect(route('customer_list'))->with('successMessage','Customer added successfully');
					}else
					{
					  $error_store=array
					  (
					   'enterface_code'     => 'T119',
					   'error_massege'      => $result,
					   'tin_no'             => '1015520022',
					  );
						 DB::table('tbl_efris_log_dashboard')->insert($error_store);  
						return redirect(route('customer_list'))->with('alertMessage', 'Customer Name not valid');
					} 
					   }else
					   {
						 $error_store=array
						 (
						  'enterface_code'     => 'T119',
						  'error_massege'      => $result,
						  'tin_no'             => '1015520022',
						 );
							DB::table('tbl_efris_log_dashboard')->insert($error_store);  
						   return redirect(route('customer_list'))->with('alertMessage', 'Customer Tin Number not valid');
					   } 
					}

					if($get_customer->efris_category=='2' && $get_customer->tin_no > 0){
						$custmer_Upload =array("tin"=> "$get_customer->tin_no");
					  // dd($custmer_Upload);
						$result =  $this->make_post('T119', $custmer_Upload);  
							//	dd($result);
						$resp = json_decode($result); 
						//dd($resp->{'taxpayer'});
						if($resp && $resp->{'taxpayer'}){
							$string = $resp->{'taxpayer'} ;
							if(strcmp(strtoupper($get_customer->customer_name),strtoupper($string->{'legalName'}))==0){
							DB::table('tbl_customer')
							->where('tbl_customer.id', $id)
							->update([
								'efris_posted'=> '1'
								]);
								return redirect(route('customer_list'))->with('successMessage','Customer added successfully');
							   }else
							   {
								 $error_store=array
								 (
								  'enterface_code'     => 'T119',
								  'error_massege'      => $result,
								  'tin_no'             => '1015520022',
								 );
									DB::table('tbl_efris_log_dashboard')->insert($error_store);  
								   return redirect(route('customer_list'))->with('alertMessage', 'Customer Name not valid');
							   } 
							}else
							{
							  $error_store=array
							  (
							   'enterface_code'     => 'T119',
							   'error_massege'      => $result,
							   'tin_no'             => '1015520022',
							  );
								 DB::table('tbl_efris_log_dashboard')->insert($error_store);  
								return redirect(route('customer_list'))->with('alertMessage', ' Customer Tin Number not valid');
							} 
							}

					if($get_customer->efris_category=='2' && $get_customer->tin_no==''){
						 
						return redirect(route('customer_list'))->with('alertMessage',' Customer Tin Number not selected');
							   
					}
					if($get_customer->efris_category==''){
						 
						return redirect(route('customer_list'))->with('alertMessage',' Customer EFRIS category not selected');
							   
					}
	}  
	public function make_post($interfaceCode, $content)
	{  
	$deviceNo = "1015520022_01";
	$data =  $this->fetchData();
	$aesKey =  $this->getAESKey();

	$json_content = json_encode($content); //request to get
	//dd($json_content);
	$isAESEncrypted = openssl_encrypt($json_content, "aes-128-ecb", $aesKey);

	if ($isAESEncrypted) {
		$data['globalInfo']['interfaceCode'] = $interfaceCode;
		$data['globalInfo']['deviceNo'] = $deviceNo;
		$data['data']['content'] = $isAESEncrypted;
		$data['data']['dataDescription']['codeType'] = "1";
		$data['data']['dataDescription']['encryptCode'] = "2";

		$privKey = $this->getPrivKey();
		$isSigned = openssl_sign($isAESEncrypted, $signature, $privKey, OPENSSL_ALGO_SHA1);
		if ($isSigned) {
			$b4signature = base64_encode($signature);
			// var_dump($b64signature); // var_dump
			$data['data']['signature'] = $b4signature;
		}
	}

	$jsonresp = $this->postReq($data);
	$resp = json_decode($jsonresp);
  //  dd($resp);
	$return_status = $resp->{'returnStateInfo'};
	$data = $resp->{'data'};
	$b64enc_content = $data->{'content'};
	if ($return_status->{'returnCode'} == '00' & $b64enc_content != "") {
		// decrypt content
		$content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
		//Log::emergency($content);
		return $content;
	}
	$content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);

	return $return_status->{'returnMessage'};

}

 function fetchData()
{
	date_default_timezone_set("Africa/Nairobi");

	return array("data" => array("content" => "", "signature" => "", "dataDescription" => array("codeType" => "0", "encryptCode" => "1", "zipCode" => "0")), "globalInfo" => array("appId" => "AP04", "version" => "1.1.20191201", "dataExchangeId" => "9230489223014123", "interfaceCode" => "T101", "requestTime" => date("Y-m-d H:i:s"), "requestCode" => "TP", "responseCode" => "TA", "userName" => "admin", "deviceMAC" => "FFFFFFFFFFFF", "deviceNo" => "", "tin" => "1015520022", "brn" => "", "taxpayerID" => "1", "longitude" => "116.397128", "latitude" => "39.916527", "extendField" => array("responseDateFormat" => "dd/MM/yyyy", "responseTimeFormat" => "dd/MM/yyyy HH:mm:ss")), "returnStateInfo" => array("returnCode" => "", "returnMessage" => ""));

}

 function getAESKey()
{
	// GET AES KEY
	$data = $this->fetchData();
	$deviceNo = "1015520022_01";
	$tin = "1015520022";
	$brn = "";
	$dataExchangeId = $this->guidv4();

	$data['globalInfo']['interfaceCode'] = "T104";
	$data['globalInfo']['dataExchangeId'] = $dataExchangeId;
	$data['globalInfo']['deviceNo'] = $deviceNo;
	$data['globalInfo']['tin'] = $tin;
	$data['globalInfo']['brn'] = $brn;
	
	$resp = $this->postReq($data);
	$jsonresp = json_decode($resp);

	$b64content = $jsonresp->{'data'}->{'content'};
	$content = json_decode(base64_decode($b64content, true));
	
	$b64passowrdDes = $content->{'passowrdDes'};
	$passowrdDes = base64_decode($b64passowrdDes);
	
	// read private key
	$privKey = $this->getPrivKey();
	
	$isDecrypted = openssl_private_decrypt($passowrdDes, $aesKey, $privKey, OPENSSL_PKCS1_PADDING);
  //  dd($isDecrypted);
	return  base64_decode($aesKey);
	
}

 function guidv4($data = null)
{
	// Generate 16 bytes (128 bits) of random data or use the data passed into the function.
	$data = $data ?? random_bytes(16);
	assert(strlen($data) == 16);

	// Set version to 0100
	$data[6] = chr(ord($data[6]) & 0x0f | 0x40);
	// Set bits 6-7 to 10
	$data[8] = chr(ord($data[8]) & 0x3f | 0x80);

	// Output the 36 character UUID.
	return vsprintf('%s%s-%s-%s-%s-%s%s', str_split(bin2hex($data), 4));
}

 function postReq($data)
{
	
	$url = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation';
		
	$curl = curl_init($url);
	
	curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'),));

	$rst = curl_exec($curl);
	curl_close($curl);    

	return $rst;
}

 function fetchUrl()
{
	return "https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation";
}

 function getPrivKey()
{ 
	// read private key
	$pkpath= url('')."/../public/ppk_key/ssevdprivkey.p12";

	$cert_store = file_get_contents($pkpath);
	$isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
	return $cert_info['pkey'];
}

public function get_cash_customer($id)
{
// 
$customer[]='';
$cash_customer =CustomerModel::where('distributor','!=',null)->where('status', '=', 'active')->get()->all(); 

foreach( $cash_customer as $cash)    
{
  $customer[]=$cash->distributor;
  
}

$customer_type2 =CustomerModel::Where('customer_type',2)->whereNotIn('id',$customer)->where('status', '=', 'active')->get();

	?> 
	<option></option>
	<?php
	foreach($customer_type2 as $subregionname)
	  {
		
		?>
		   <option id="dist" value="<?php echo $subregionname->id ?>"<?php if($subregionname->id == in_array($subregionname->id,$customer)) { echo "selected"; } ?> > <?php echo $subregionname->customer_code." - ".$subregionname->customer_name; ?> </option>	
		<?php		
	  } 
}	   

 }
