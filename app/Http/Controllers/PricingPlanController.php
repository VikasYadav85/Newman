<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PricingPlanModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\CustomerCategoryModel;
use App\Models\MaterialCategoryModel;
use App\Models\MaterialMasterModel; 
use App\Models\RegionTypeModel; 
use App\Models\SubRegionTypeModel; 
use App\Models\CustomerModel;
use App\Models\RouteModel;
use App\Models\GLMasterModel;
use App\Models\WarehouseModel;
use App\Models\NewPricingPlanneHistory;
use App\Models\PricingPlanneHistory;
use App\Models\ClientModel;
use App\Exports\PricingTemplateExport;
use App\Exports\PricingExportRowWise;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Session;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;


class PricingPlanController extends Controller
 {

  
   public function list()
	{
		$get_data = DB::table('tbl_pricing_plan')->orderBy('id', 'DESC')->get()->all();;
		return view('Master_Configuration.pricing_plan_list',compact('get_data'));
	}
	
	public function pricing_plan_list_ajax()
	  {
		
		$role = login_role_info();
		$query = DB::table('tbl_pricing_plan')
			->leftJoin('tbl_customer_type', 'tbl_pricing_plan.price_applied_on', '=', 'tbl_customer_type.id')
			->select('tbl_pricing_plan.*', 'tbl_customer_type.customer_type_name');
		$get_filtered_datas = $query->orderBy('tbl_pricing_plan.id', 'DESC')->get();
		
		$stock_requests = [];
		foreach ($get_filtered_datas as $key => $get_filters) {

			$applied_on='';
			if($get_filters->price_applied_on==1)
			{
			  $applied_on='Distributor';

			}else if($get_filters->price_applied_on==2){

			  $applied_on='Route';

			}else if($get_filters->price_applied_on==3){

			  $applied_on='Outlet';

			}else{

			  $applied_on='Key Account';

			}
			$stock_requests[$key]['plan_name'] = $get_filters->plan_name;
			$stock_requests[$key]['price_applied_on'] = ucfirst($applied_on); // Assuming  
			$stock_requests[$key]['valid_from'] = date("d M Y", strtotime($get_filters->valid_from));
			$stock_requests[$key]['valid_to'] = date("d M Y", strtotime($get_filters->valid_to));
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
						<a class="dropdown-item" href="pricing_plan_edit/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>

							<a class="dropdown-item" href="pricing_plan_view/' . $stock_requests['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>

						<a class="dropdown-item" href="pricing_plan_download_row_wise/' . $stock_requests['id'] . '"><i class="fas fa-download" aria-hidden="true"> Download</i> </a>
					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
   }
	

   public function view($id)
	{    
	    $user_id=Session::get('user_id'); 

		$header =  DB::table('tbl_pricing_plan')
		->select( 'tbl_pricing_plan.*')
		->where('tbl_pricing_plan.id','=',$id)
		->get()->all();
		 
		if ($header == null) {
			return redirect(route('pricing_plan_list'))->with('successMessage', "No Record Found");
			  } 
		$material_id=explode(",",$header[0]->material_id);
        $material =MaterialMasterModel::where('status', '=', 'active')->whereIn('id',$material_id)->orderBy('material_name','asc')->get();

	   /* $get_data_details =DB::table('tbl_new_price')
	   ->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
	   ->select('tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_new_price.new_price','tbl_new_price.current_price')
	   ->where('tbl_new_price.header_id','=',$id)
	   ->get()
	   ->all(); */
	   

	    return view('Master_Configuration.pricing_plan_view',compact('header','material'));
	}
    
	
	public function view_pricing_get_info($flag,$applied_on)
	{ 
		if($flag==1)
		{
		  $distributor_id=explode(",",$applied_on);
		  $distributor =CustomerModel::get()->sortByDesc('id')->whereIn('id', $distributor_id)->where('status', '=', 'active');
		    ?>

		 <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		 <thead class='text-white'> 
		  <tr style='background-color: #00000f;'>
		    <th class='text-center'> Distributor Code</th>
		    <th class='text-center'> Distributor Name </th>
		 </tr>
		 </thead>
		 <tbody>
			<?php
			foreach($distributor as $salesman)
			  {
				 ?>
				     <tr>
                                <td><?php echo $salesman->customer_code; ?></td>
                                <td><?php echo $salesman->customer_name; ?></td>
                     <tr>
				<?php		
			  }
            ?>
			</tbody>
            </table>
		<?php
		}elseif($flag==2){

		    $region_id=explode(",",$applied_on);
			$region =RegionTypeModel::get()->sortByDesc('id')->whereIn('id', $region_id)->where('status', '=', 'active');
			  ?>
  
		   <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		   <thead class='text-white'> 
			<tr style='background-color: #00000f;'>
			  <th class='text-center'> Region Code</th>
			  <th class='text-center'> Region Name </th>
		   </tr>
		   </thead>
		   <tbody>
			  <?php
			  foreach($region as $salesman)
				{
				   ?>
					   <tr>
								  <td><?php echo $salesman->region_code; ?></td>
								  <td><?php echo $salesman->region_name; ?></td>
					   <tr>
				  <?php		
				}
			  ?>
			  </tbody>
			  </table>
		  <?php


		}elseif($flag==3){

			$suregion_id=explode(",",$applied_on);
			$subregion =SubRegionTypeModel::get()->sortByDesc('id')->whereIn('id', $suregion_id)->where('status', '=', 'active');
			  ?>
  
		   <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		   <thead class='text-white'> 
			<tr style='background-color: #00000f;'>
			  <th class='text-center'> Sub Region Code</th>
			  <th class='text-center'> Sub Region Name </th>
		   </tr>
		   </thead>
		   <tbody>
			  <?php
			  foreach($subregion as $salesman)
				{
				   ?>
					   <tr>
								  <td><?php echo $salesman->sub_region_code; ?></td>
								  <td><?php echo $salesman->sub_region_name; ?></td>
					   <tr>
				  <?php		
				}
			  ?>
			  </tbody>
			  </table>
		  <?php

		}elseif($flag==4){

			$route_id=explode(",",$applied_on);
			$route =RouteModel::get()->sortByDesc('id')->whereIn('id', $route_id)->where('status', '=', 'active');
			  ?>
  
		   <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		   <thead class='text-white'> 
			<tr style='background-color: #00000f;'>
			  <th class='text-center'> Route Code</th>
			  <th class='text-center'> Route Name </th>
		   </tr>
		   </thead>
		   <tbody>
			  <?php
			  foreach($route as $salesman)
				{
				   ?>
					   <tr>
								  <td><?php echo $salesman->route_code; ?></td>
								  <td><?php echo $salesman->route_name; ?></td>
					   <tr>
				  <?php		
				}
			  ?>
			  </tbody>
			  </table>
		  <?php

		}else{
			$distributor_id=explode(",",$applied_on);
		    $distributor =CustomerModel::get()->sortByDesc('id')->whereIn('id', $distributor_id)->where('status', '=', 'active')->where('route_id', '=', null);
		    ?>

		 <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		 <thead class='text-white'> 
		  <tr style='background-color: #00000f;'>
		    <th class='text-center'> Customer Code</th>
		    <th class='text-center'> Customer Name </th>
		 </tr>
		 </thead>
		 <tbody>
			<?php
			foreach($distributor as $salesman)
			  {
				 ?>
				     <tr>
                                <td><?php echo $salesman->customer_code; ?></td>
                                <td><?php echo $salesman->customer_name; ?></td>
                     <tr>
				<?php		
			  }
            ?>
			</tbody>
            </table>
		<?php


		}


	  /*  $user_id=Session::get('user_id'); 

		$header =  DB::table('tbl_pricing_plan')
		->select( 'tbl_pricing_plan.*')
		->where('tbl_pricing_plan.id','=',$id)
		->get()->all();
		
		$material_id=explode(",",$header[0]->material_id);
        $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('id',$material_id);

	    $get_data_details =DB::table('tbl_new_price')
	   ->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
	   ->select('tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_new_price.new_price','tbl_new_price.current_price')
	   ->where('tbl_new_price.header_id','=',$id)
	   ->get()
	   ->all(); */


	    
	}
   public function add()
	 {
		 $user_id=Session::get('user_id');

		$customer_category_id =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$customer =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 2)->where('status', '=', 'active');

		$keyaccount =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 3)->where('route_id', '=', 0);

		$route_id =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$region= RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$material_category_id =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=', 3);
		 
		   $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

		return view('Master_Configuration.pricing_plan',compact('customer_category_id','material_category_id','material_master','customer','route_id','login_user','region','distributor','keyaccount'));
   }

  

   public function pricing_plan_template()
	 {
		 $user_id=Session::get('user_id');

		$customer_category_id =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$customer =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 2)->where('status', '=', 'active');

		$keyaccount =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 3)->where('route_id', '=', 0);

		$route_id =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$region= RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$material_category_id =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=', 3);
		 
		   $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

		return view('Master_Configuration.template_pricing_plan',compact('customer_category_id','material_category_id','material_master','customer','route_id','login_user','region','distributor','keyaccount'));
   }

   

   public function pricing_plan_download_row_wise($id)
	  {
		 
         return Excel::download(new PricingExportRowWise($id), 'pricing_plan_download.xls');
      }


  
  public function edit($id)
   {  
	   
	$user_id=Session::get('user_id');

	$customer_category_id =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

	$customer =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active');

	$distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 2)->where('status', '=', 'active');

	$keyaccount =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 3)->where('route_id', '=', 0);

	$route_id =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');

	$region= RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

	$material_category_id =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

	$get_data=PricingPlanModel::find($id);

	if (!is_object($get_data)) {
		return redirect(route('pricing_plan_list'))->with('successMessage', "No Record Found");
		  } 

	$get_data_details =DB::table('tbl_new_price')	  
		     ->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
  
		    ->select('tbl_new_price.*','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->  where('tbl_new_price.header_id', '=', $id)->get()->all();	


	 $material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=', 3);
	 
	   $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		return view('Master_Configuration.pricing_plan_edit',compact('customer_category_id','material_category_id','material_master','customer','route_id','login_user','region','distributor','keyaccount','get_data','get_data_details'));
    
			
    }
   
  public function save(Request $request)
	{
	
		ini_set('memory_limit', '-1');
		$unit_price=explode(",",$request->unit_price);
		$new_price=explode(",",$request->new_price);
		$uom_array=explode(",",$request->uom_array);
		$material_data=explode(",",$request->material_id);
		/* dd($material_data,$uom_array,$new_price); */
		  $user_id=Session::get('user_id');
		  $company_id=Session::get('company_id');
		$newDate = date("Y-m-d g:i a");
	    $current = Carbon::now();
	   $data=new PricingPlanModel; 
	       
		if($request->updated_id)
          {   
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			 $distributor=0;
			 $region=0;
			 $subregion=0;
			 $route=0;
			 $key_account=0;

			 $impmaterial_id =  $request->material_id;
			 

		             if($request->price_applied_on==1)
						{
							if($request->has('distributor') && $request->distributor!=null)
					        {
						       $distributor = $request->distributor;
					        }
                             
						}else if($request->price_applied_on==2){

							
						      $region = $request->region_id;
					          $subregion = $request->sub_region_id;
							  $route =  $request->route_id;
							  
							 

						}
						else if($request->price_applied_on==4){

						    	if($request->has('key_account') && $request->key_account!=null)
								{
								   $key_account =  $request->key_account;
								
								}

						}

            	$data3=array   
				       ( 

						 'plan_name'              =>  $request->plan_name,
						 'company_id'             =>  $company_id, 
						 'price_applied_on'       =>  $request->price_applied_on,
						 'region_id'              =>  $region,
						 'sub_region_id'          =>  $subregion,
						 'route_id'               =>  $route,
						 'distributor_id'         =>  $distributor,
						 'key_account'            =>  $key_account,
						 'valid_from'             =>  $request->valid_from,
						 'valid_to'               =>  $request->valid_to,
						 'status'                 =>  $request->status,
						 'material_id'            =>  $impmaterial_id,
						 'updated_at'             =>  $current,
						 'updated_user'           =>  $user_id,

						
			            );

				 
			    DB::table('tbl_new_price')->where('header_id',$request->updated_id)->delete();

				DB::table('tbl_pricing_plan')->where('id','=',$request->updated_id)->update($data3);	
  
				$updatedId =PricingPlanneHistory::insertGetId([
					'pricing_id'   => $request->updated_id,
					'updated_user' => $user_id,
					'updated_at'   => $current,
				] + $data3);
                 
	          $i=0;
			  foreach($material_data as $key => $n)
			  { 
				$material_uom_price=DB::table('tbl_material_uom')
				->select('tbl_material_uom.*')->where('material_id', '=',$n)->get()->all();
				
				foreach($material_uom_price as $key => $data){

					if(isset($new_price[$i])){	

						$data2=array
							(				 
								'header_id'        =>  $request->updated_id,
								'material_id'      =>  $n,
								'uom_id'           =>  $uom_array[$i], 
								'current_price'    =>  $unit_price[$i],
								'new_price'        =>  $new_price[$i], 
								'updated_at'       =>  $current,
							);
							$new_price_data =DB::table('tbl_new_price')->insertGetId($data2); 
                        
						NewPricingPlanneHistory::insert([
								'parent_id'            => $request->updated_id,
								'pricing_history_id'   => $updatedId,
								'header_id'            => $new_price_data,
								'updated_user'         => $user_id,
								'updated_at'           => $current,
							] + $data2);
			
					 }
					$i++;
				  }
			  }
			  
			
		
			  return ajax_response(true, [],'', "Pricing Updated successfully", $this->success);
			 
		  }
		 else
		  {
	
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			 $distributor=0;
			 $region=0;
			 $subregion=0;
			 $route=0;
			 $key_account=0;

			/*  $impmaterial_id = implode(",", $request->material_id); 
		             if($request->price_applied_on==1)
						{
							if($request->has('distributor') && $request->distributor!=null)
					        {
						       $distributor = implode(",", $request->distributor);
					        }
                             
						}else if($request->price_applied_on==2){

							if($request->has('region')  && $request->region!=null)
					         {
						      $region = implode(",", $request->region);
					    
					         }

							 if($request->has('sub_region_id')  && $request->sub_region_id!=null)
							 {
							   $subregion = implode(",", $request->sub_region_id);
							 
							 }

							 if($request->has('route_id') && $request->route_id!=null)
							 {
								 $route = implode(",", $request->route_id);
							  
							 }

						}
						else if($request->price_applied_on==4){

						    	if($request->has('key_account') && $request->key_account!=null)
								{
								   $key_account = implode(",", $request->key_account);
								
								}

						} */
						$impmaterial_id =  $request->material_id;
						if($request->price_applied_on==1)
						{
							if($request->has('distributor') && $request->distributor!=null)
							{
							   $distributor = $request->distributor;
							}
							 
						}else if($request->price_applied_on==2){
		   
							
							  $region = $request->region_id;
							  $subregion = $request->sub_region_id;
							  $route =  $request->route_id;
							  
							 
		   
						}
						else if($request->price_applied_on==4){
		   
								if($request->has('key_account') && $request->key_account!=null)
								{
								   $key_account =  $request->key_account;
								
								}
		   
						}
						 

            	$data3=array   
				       ( 

						 'plan_name'              =>  $request->plan_name,
						 'company_id'             =>  $company_id, 
						 'price_applied_on'       =>  $request->price_applied_on,
						 'region_id'              =>  $region,
						 'sub_region_id'          =>  $subregion,
						 'route_id'               =>  $route,
						 'distributor_id'         =>  $distributor,
						 'key_account'            =>  $key_account,
						 'valid_from'             =>  $request->valid_from,
						 'valid_to'               =>  $request->valid_to,
						 'status'                 =>  $request->status,
						 'material_id'            =>  $impmaterial_id,
						 'created_at'             =>  $current,
						 'created_user'           =>  $user_id,

						
			            );
				  
				  $header_id =DB::table('tbl_pricing_plan')->insertGetId($data3);	   
                  
				  $updatedId =PricingPlanneHistory::insertGetId([
					'pricing_id'   => $header_id,
					'created_user' => $user_id,
					'created_at'   => $current,
				] + $data3);

				$i=0;
				foreach($material_data as $key => $n)
				{ 
					$material_uom_price=DB::table('tbl_material_uom')
			         ->select('tbl_material_uom.*')->where('material_id', '=',$n)->get()->all();
					 
					 foreach($material_uom_price as $key => $data){
  
					  if(isset($new_price[$i])){	
  
						  $data2=array
							  (				 
								  'header_id'        =>  $header_id,
								  'material_id'      =>  $n,
								  'uom_id'           =>  $uom_array[$i], 
								  'current_price'    =>  $unit_price[$i],
								  'new_price'        => $new_price[$i], 
								  'created_at'       =>  $current,
							  );
							 
							  $new_price_data=DB::table('tbl_new_price')->insertGetId($data2); 
							  NewPricingPlanneHistory::insert([
								'parent_id'            => $header_id,
								'pricing_history_id'   => $updatedId,
								'header_id'            => $new_price_data,
								'created_user'         => $user_id,
								'created_at'           => $current,
							] + $data2);
					   }
					  $i++;
					}
				}
				
			  
		          
	  /*   foreach($request->material_id as $key => $n)
		    { 
                foreach($request->new_price[$n] as $key1 => $details)
					{
					   if($details){	 
							$data2=array
								(				 
								//	'header_id'        =>  $header_id,
									'material_id'      =>  $n,
									'uom_id'           =>  $request->uom_id[$n][$key1], 
									'current_price'    =>  $request->unit_price[$n][$key1],
									'new_price'        => $details, 
									'created_at'       =>  $current,
								);
								dd($data2);
								DB::table('tbl_new_price')->insert($data2); 
						 }
					}
			  } */
			  return ajax_response(true, [],'', "Pricing Plan Added successfully", $this->success);
		}
		 //return ajax_response(true, [],'', "Pricing Plan Added successfully", $this->success);
			//  return redirect(route('pricing_plan_list'))->with('successMessage','Pricing Plan Added Successfully');
			 
	 }

public function pricing_plan_template_save(Request $request)
	 {
	
		ini_set('memory_limit', '-1');
           $user_id=Session::get('user_id');
		   $company_id=Session::get('company_id');
		   
		 $newDate = date("Y-m-d g:i a");
		// dd($newDate);  
		 $current = Carbon::now();
		$data=new PricingPlanModel; 
		
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
		$distributor=0;
		$region=0;
		$subregion=0;
		$route=0;
		$keyaccount=0;
        
		if($request->price_applied_on==1)
				{
					if($request->has('distributor') && $request->distributor!=null)
					{
						$distributor = implode(",", $request->distributor);
					}
					
				}else if($request->price_applied_on==2){

					if($request->has('region')  && $request->region!=null)
					{
					$region = implode(",", $request->region);
				
					}

					if($request->has('sub_region_id')  && $request->sub_region_id!=null)
					{
						$subregion = implode(",", $request->sub_region_id);
					
					}

					if($request->has('route_id') && $request->route_id!=null)
					{
						$route = implode(",", $request->route_id);
					
					}

				}
				else if($request->price_applied_on==4){

						if($request->has('keyaccount') && $request->keyaccount!=null)
						{
							$keyaccount = implode(",", $request->keyaccount);
						
						}

				}

				
		
			$path = $request->file('file')->getRealPath();
	        $data22 = array_map('str_getcsv', file($path));
            $csv_data = array_slice($data22, 0, 2);
            $mat_id = array();
		
	     /* START purchasing Price UPLOAD */
			/* $ctn_name='CAR';
			$dzn_name='DZN';
			$pcs_name='PCS';
			$ctn_id='1';
			$dzn_id='2';
			$pcs_id='3';
		   
			$dzn_size='12';
			$pcs_size='1';
		   foreach($data22 as $key => $details)
		   { 
			   if($key!=0){
					 if(!$details[0]==""){
						   $get_data = DB::table('tbl_material_master')
						   ->select('tbl_material_master.*')
						   ->where('tbl_material_master.material_code',$details[0])
						   ->orderBy('id', 'DESC')->first();
					   
						   if(is_object($get_data)){
							   
							   MaterialMasterModel::where("id",$get_data->id)->update([
									   "unit_price"=>str_replace(',', '', $details[5]),
									   "alt_uom"=>$pcs_id.','.$ctn_id.','.$dzn_id,
									   "alt_uom_name"=>$pcs_name.','.$ctn_name.','.$dzn_name,
									   "alt_packing_size"=>$pcs_size.','.$details[2].','.$dzn_size,
									   "alt_unit_price"=>str_replace(',', '', $details[5]).','.str_replace(',', '', $details[3]).','.str_replace(',', '', $details[4])
									]);
	   
	   
								   DB::table('tbl_material_uom')->where("id",$get_data->id)->where("uom_id",2)->update([
								   "unit_price"=>str_replace(',', '', $details[4])
							   
								   ]);
						   
								   DB::table('tbl_material_uom')->where("id",$get_data->id)->where("uom_id",1)->update([
								   "unit_price"=>str_replace(',', '', $details[3])
							   
								   ]);
						   
								   DB::table('tbl_material_uom')->where("id",$get_data->id)->where("uom_id",3)->update([
								   "unit_price"=>str_replace(',', '', $details[5])
							   
								   ]);
						   }			
					 }
				 }
			   }	
			   dd("hello"); */
        /* END purchasing Price UPLOAD */
		
/* Adding General ledger accourding to the customer */
/* 	$user_id=Session::get('user_id');
	$login_user = DB::table('tbl_user')
	->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
	->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
	->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
	'tbl_company.menu_id','tbl_user.company_id')
	->where('tbl_user.id', '=', $user_id)
	->get()->first();
	foreach($data22 as $key => $details)
	{ 
			  if($details[1]==""){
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
					
					$data=new GLMasterModel; 
					$data->gl_code=$last_code;
					$data->gl_name=$details[3];
					$data->account_group=1;
					$data->account_sub_group=26;
					$data->gl_type=2;
					$data->general_ledger=0; 
					$data->budget_check=0; 
					
					$data->created_user= Session::get('user_id');
					$data->company_id=$login_user->company_id;
					
					
					$customer = new CustomerModel; 
					$customer = CustomerModel::where("id",$details[0])->update(['gl_code'=> $last_code]);
					$data->customer_gl=$details[0];
					$data->save();
				
          

		}	

	} */


/* end Adding General ledger */


         
$i=0;

			foreach($data22 as $key => $details)
			{ 
		
				if($key!=0){
				
					$material =DB::table('tbl_material_master')->select('tbl_material_master.id')->where('material_code', $details[1])->get()->first();
				 
					  if(is_object($material)){
						 $mat_id[]=$material->id;
					  }
					  
				 }

			}

			$impmaterial_id = implode(",", $mat_id);

			$data3=array   
			( 

			  'plan_name'              =>  $request->plan_name,
			  'company_id'             =>  $company_id, 
			  'price_applied_on'       =>  $request->price_applied_on,
			  'region_id'              =>  $region,
			  'sub_region_id'          =>  $subregion,
			  'route_id'               =>  $route,
			  'distributor_id'         =>  $distributor,
			  'key_account'            =>  $keyaccount,
			  'valid_from'             =>  $request->valid_from,
			  'valid_to'               =>  $request->valid_to,
			  'status'                 =>  $request->status,
			  'material_id'            =>  $impmaterial_id,
			  'created_at'             =>  $current,
			  'created_user'           =>  $user_id,

			 );
	 // dd($data3);
	 $i=0;
	 $p=0;
	 $d=0;
	 $c=0;
         $header_id =DB::table('tbl_pricing_plan')->insertGetId($data3);
           foreach($data22 as $key => $details)
			 { 
				
				 if($key!=0){
$i++;
			 $material =DB::table('tbl_material_master')->select('tbl_material_master.id')->where('material_code', $details[1])->get()->first();
			if(is_object($material)){

						  $material_uom_price=DB::table('tbl_material_uom')
			               ->select('tbl_material_uom.*')->where('material_id', '=',$material->id)->get()->all();

						   foreach($material_uom_price as $key1 => $details1)
							{
								/* if($details1->uom=='CAR')
								{
							/* 		$c++; 
									if(isset($details[3])){
									
										$data2=array
											(				 
												'header_id'        =>  $header_id,
												'material_id'      =>  $material->id,
												'uom_id'           =>  $details1->uom_id, 
												'current_price'    =>  $details1->unit_price,
												'new_price'        =>  $details[3], 
												'created_at'       =>  $current,
											);
											DB::table('tbl_new_price')->insert($data2); 
									 }
								}else */ 
								if($details1->uom=='Piece'){
									/* $p++; */
                                   if(isset($details[3])){
											$data2=array
												(				 
													'header_id'        =>  $header_id,
													'material_id'      =>  $material->id,
													'uom_id'           =>  $details1->uom_id, 
													'current_price'    =>  $details1->unit_price,
													'new_price'        =>  $details[3], 
													'created_at'       =>  $current,
												);
												DB::table('tbl_new_price')->insert($data2); 
									  }
								}
								else if($details1->uom=='Bag'){
									/* $p++; */
                                   if(isset($details[3])){
											$data2=array
												(				 
													'header_id'        =>  $header_id,
													'material_id'      =>  $material->id,
													'uom_id'           =>  $details1->uom_id, 
													'current_price'    =>  $details1->unit_price,
													'new_price'        =>  $details[3], 
													'created_at'       =>  $current,
												);
												DB::table('tbl_new_price')->insert($data2); 
									  }
								}
							}
						}
					}
			   } 
			/*  dd($i,$c,$p,$d); */
		 
			   return redirect(route('pricing_plan_list'))->with('successMessage','Pricing Plan Added Successfully');
			  
	  }
	

//testing in json_decode
   public function get_material_price2($id,$val)
	{
	  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
	  $alt_uom = explode(",",$material->alt_uom);				   
	  $key = array_search($id, $alt_uom);				   
	  $alt_unit_price = explode(",",$material->alt_unit_price);
	  echo $alt_unit_price[$key];
		
	}  
	 

	//testing in json_decode
   public function download_template_pricing_plan()
	{
	
        return Excel::download(new PricingTemplateExport(), 'pricing_plan.csv');
		
	}

   public function pricing_plan_material_detailsUom2($id,$row)
    {
		//dd($id);
	  $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  $material_master = DB::select('SELECT t2.id, t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
	  t1.alt_uom) WHERE t1.`id`='.$id.'');				
	  $get_material_price=MaterialMasterModel::find($id);				
	  $alt_unit_price = explode(",",$get_material_price->alt_uom);
	 // dd($material_master);
	  
	  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);

	  foreach($material_master as $key=>$data)
		{
	
		 ?>
		 <option  <?php if($data->id == $material->uom_id)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
			  <?php
	 
		}
    }

   public function get_material2()
    {		
	  $material_id =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
      	  
	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($material_id as $material_name)
	    {
		  ?>
		  <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
		  <?php		
	    }		
	}
	
  /*  public function get_approved1($id)
	{	
           	
	  DB::table('tbl_pricing_plan')
	   ->where('id', $id)
	   ->update(['status' => 'active']);

	} */
	
   public function get_cancel_load1($material_category_id,$id)
	{	
	dd($material_category_id);
	  DB::table('tbl_pricing_plan')
	   ->where('id', $id)
	   ->update([
				 
				'material_category_id'  => $material_category_id
		       ]);
			   
			     return view(route('pricing_plan_view'));   
    }

	public function pricing_get_sub_region($id,$edit_id)
	{	
		/* dd($id,$edit_id); */

       $region_id=explode(",",$id);
	   $edit_id=explode(",",$edit_id);
	   
       $get_data=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_id)->where('status', '=', 'active');
    
		?>
	  
	   <?php
	   foreach($get_data as $salesman)
		 {
			?>
		   <option <?php if(in_array($salesman->id, $edit_id))  echo "selected"; ?>  value="<?php echo $salesman->id ?>"  ><?php echo $salesman->sub_region_code." - ".$salesman->sub_region_name ?></option>	
		   <?php		
		 }
	  
    }


	public function pricing_get_price_plan($id,$edit_id)
	{
		/* dd($id , $edit_id); */
		$material_id=explode(",",$id);

        $material =MaterialMasterModel::where('status', '=', 'active')->whereIn('id',$material_id)->orderBy('material_name','asc')->get();

	  if($edit_id>0)
	  {
        ?>
	  <?php
		foreach($material as $data)
		  {
			 $material_uom_price=DB::select("SELECT riheader.*,user_p.new_price,user_p.current_price
			         FROM  tbl_material_uom as riheader
			         LEFT JOIN (SELECT * FROM tbl_new_price WHERE material_id=".$data->id." AND header_id=".$edit_id." ) as user_p on riheader.uom_id=user_p.uom_id
			         WHERE riheader.material_id=".$data->id." ");
					 
			 ?>
			  <tr>
				 <td class="font-weight-bold text-justify text-left"><?php echo $data->material_code ?> <input type="hidden" maxlength="125" name="material_id[]" id="plan_name" value="<?php echo $data->id; ?>" autocomplete="off" required class="mat_id"> </td>
				 <td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->material_name) ?></td>
				 <td class="font-weight-bold text-justify text-left">
					 <?php 
					  foreach($material_uom_price as $material_uom)
						 {
							 ?>
							   <input maxlength="125" type="hidden" name="uom_id[<?php echo $data->id; ?>][]" id="plan_name" value="<?php echo $material_uom->uom_id; ?>" autocomplete="off" required class="uom_<?php echo $data->id; ?>_<?php echo $material_uom->uom_id; ?> uom_id">
 
							   <input maxlength="125" type="hidden" name="unit_price[<?php echo $data->id; ?>][]" id="plan_name" value="<?php echo $material_uom->unit_price; ?>" autocomplete="off" required class="unit_<?php echo $data->id; ?>_<?php echo $material_uom->uom_id; ?> unit_price">
							   
							  <strong><?php echo $material_uom->uom ?> </strong> : <?php echo number_format($material_uom->unit_price,2); ?>
							   <br><br>
							 
						 <?php
						 }
					  ?>
				 </td>
				 <td class="font-weight-bold text-justify text-left">
 
				 <?php 
					  foreach($material_uom_price as $material_uom)
						 {
							 ?>
							   <input placeholder="<?php echo $material_uom->uom ?>" maxlength="125" name="new_price[<?php echo $data->id; ?>][]" id="" value="<?php echo $material_uom->new_price ?>" autocomplete="off" class="new_<?php echo $data->id; ?>_<?php echo $material_uom->uom_id; ?> new_price">
							   <br><br>
							 
						 <?php
						 }
					  ?>
				 </td>
			  </tr>	
		  <?php
	   }
	  }	else{
	   ?>
	  
	   <?php
	   foreach($material as $data)
		 {
			$material_uom_price=DB::table('tbl_material_uom')
			->select('tbl_material_uom.*')->where('material_id', '=',$data->id)->get()->all();
			
			?>
			 <tr>
				<td class="font-weight-bold text-justify text-left"><?php echo $data->material_code ?> <input type="hidden" maxlength="125" name="material_id[]" id="plan_name" value="<?php echo $data->id; ?>" autocomplete="off" required class="mat_id"> </td>
				<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->material_name) ?></td>
				<td class="font-weight-bold text-justify text-left">
					<?php 
					 foreach($material_uom_price as $material_uom)
				        {
							?>
						      <input maxlength="125" type="hidden" name="uom_id[<?php echo $data->id; ?>][]" id="plan_name" value="<?php echo $material_uom->uom_id; ?>" autocomplete="off" required class="uom_<?php echo $data->id; ?>_<?php echo $material_uom->uom_id; ?> uom_id">

							  <input maxlength="125" type="hidden" name="unit_price[<?php echo $data->id; ?>][]" id="plan_name" value="<?php echo $material_uom->unit_price; ?>" autocomplete="off" required class="unit_<?php echo $data->id; ?>_<?php echo $material_uom->uom_id; ?> unit_price">
							  
                             <strong><?php echo $material_uom->uom ?> </strong> : <?php echo number_format($material_uom->unit_price,2); ?>
		                      <br><br>
                            
                        <?php
						}
				     ?>
				</td>
				<td class="font-weight-bold text-justify text-left">

				<?php 
					 foreach($material_uom_price as $material_uom)
				        {
							?>
						      <input placeholder="<?php echo $material_uom->uom ?>" maxlength="125" name="new_price[<?php echo $data->id; ?>][]" id="" value="" autocomplete="off" class="new_<?php echo $data->id; ?>_<?php echo $material_uom->uom_id; ?> new_price">
		                      <br><br>
                            
                        <?php
						}
				     ?>
				</td>
			 </tr>	
	     <?php
      }
	 }
   }
 
	public function pricing_get_route($id,$edit_id)
	{	
	     $w_id=array();
		$subregion_id=explode(",",$id);
		$edit_id=explode(",",$edit_id);

	

		$get_data = WarehouseModel::all()->sortByDesc('id')->whereIn('sub_region', $subregion_id)->where('status', '=', 'active')->where('warehouse_type', '=', 1);
          
		foreach($get_data as $key=> $data)
		{
          $w_id[]=$data->id;
		}

		$get_data=RouteModel::all()->sortByDesc('id')->whereIn('sub_region_id', $subregion_id)->where('status', '=', 'active');
    
		  ?>
		 <?php
		 foreach($get_data as $salesman)
		   {
			  ?>
			  <option <?php	if(in_array($salesman->id, $edit_id))  echo "selected"; ?> value="<?php echo $salesman->id ?>"  ><?php echo $salesman->route_code." - ".$salesman->route_name ?></option>	
			 <?php		
		   }

    }
	
   public function get_material_alt_packing_size1($id,$val)
	{
		// dd($id);
	 
	  $material_id=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	

	  $alt_uom = explode(",",$material_id->alt_packing_size);
   
	  $key = array_search($id, $alt_uom);
   
	  $alt_alt_packing_size = explode(",",$material_id->alt_packing_size);
	 
	  echo $alt_alt_packing_size[$key];

    }


	// 
	public function route_pricing_plan_list_report()
	{
		$route_pricing_plan = DB::table('tbl_pricing_plan')->orderBy('id', 'DESC')->get()->all();
		// dd($route_pricing_plan);
		return view('Master_Configuration.route_pricing_plan_list',compact('route_pricing_plan'));
	}
	
	public function route_pricing_plan_view_report($id)
	{    
		
	    $user_id=Session::get('user_id'); 

		$header =  DB::table('tbl_pricing_plan')
		->select( 'tbl_pricing_plan.*')
		->where('tbl_pricing_plan.id','=',$id)
		->get()->all();
		
		$material_id=explode(",",$header[0]->material_id);
        $material =MaterialMasterModel::where('status', '=', 'active')->whereIn('id',$material_id)->orderBy('material_name','asc')->get();

	   /* $get_data_details =DB::table('tbl_new_price')
	   ->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
	   ->select('tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_new_price.new_price','tbl_new_price.current_price')
	   ->where('tbl_new_price.header_id','=',$id)
	   ->get()
	   ->all(); */


	    return view('Master_Configuration.route_pricing_plan_report_view',compact('header','material'));
	}
    
	//
 }
  