<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\RouteModel;
use App\Models\ManageCodeModel;
use App\Models\CustomerModel;
use App\Models\WarehouseModel;
use App\Models\VehicleModel;
use App\Models\SalesAreaModel;
use Illuminate\Support\Facades\DB;
use App\Models\LoginDetailsModels; 
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteTransactionsReportsExport;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class RouteController extends Controller
 {
   public function list()
    {
		//$get_data = RouteModel::all()->sortByDesc('id');

		 $details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 $warehouse=explode(",",$login_details['warehouse_id']);
		 $route=explode(",",$login_details['route_id']);
		if($login_details['role']==1)
		{
			$get_data = DB::table('tbl_route')
			->leftJoin('tbl_sales_area', 'tbl_route.sales_area_id', '=', 'tbl_sales_area.id')
			->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_vehicle', 'tbl_route.vehicle_id', '=', 'tbl_vehicle.id')

			->select('tbl_route.*', 'tbl_sales_area.sales_area_code','tbl_sales_area.sales_area_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_vehicle.vehicle_code','tbl_vehicle.vehicle_number')
			->whereIn('tbl_route.id',$route)
			->orderBy('id', 'DESC')->get();
		}
		else{

			$get_data = DB::table('tbl_route')
			->leftJoin('tbl_sales_area', 'tbl_route.sales_area_id', '=', 'tbl_sales_area.id')
			->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_vehicle', 'tbl_route.vehicle_id', '=', 'tbl_vehicle.id')

			->select('tbl_route.*', 'tbl_sales_area.sales_area_code','tbl_sales_area.sales_area_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_vehicle.vehicle_code','tbl_vehicle.vehicle_number')
			->orderBy('id', 'DESC')->get();


		}
    	  return view('Master_Configuration.route_list',compact('get_data'));
    }

	public function route_list_ajax(Request $request)
	{
		 $role = login_role_info();
		 $current_date=date("Y-m-d");
		if($request->ajax()) {
		         $query =DB::table('tbl_route')
				   ->leftJoin('tbl_sales_area', 'tbl_route.sales_area_id', '=', 'tbl_sales_area.id')
				   ->leftJoin('tbl_customer', 'tbl_route.distibutor_id', '=', 'tbl_customer.id')
				   ->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
				   ->leftJoin('tbl_vehicle', 'tbl_route.vehicle_id', '=', 'tbl_vehicle.id')
				   ->select('tbl_route.*', 'tbl_sales_area.sales_area_code','tbl_sales_area.sales_area_name','tbl_warehouse.warehouse_code',
				   'tbl_warehouse.warehouse_name','tbl_vehicle.vehicle_code','tbl_vehicle.vehicle_number','tbl_customer.customer_name');
				//    if(count($request->all()) < 1)
				//    {
				// 	  $query->whereBetween(DB::raw("(STR_TO_DATE(tbl_route.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
				//    }	
				   
				// 	if($request->get('fromdates') != ''){
				// 		$query->whereBetween(DB::raw("(STR_TO_DATE(tbl_route.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
				// 	}
				   if($role->is_route_access==1)
					{
					   $query->whereIn('tbl_route.id',explode(",",$role->route_id));
					}
				 $get_filtered_datas =$query->orderBy('id', 'DESC')->get();
		       
			   $stock_requests=array();
				foreach($get_filtered_datas as $key=>$get_filters)
				{
				  $stock_requests[$key]['route']         = ucfirst($get_filters->route_code) .'-'. ucfirst($get_filters->route_name);
				  $stock_requests[$key]['sales_area']    = ucfirst($get_filters->sales_area_name);
				  $stock_requests[$key]['warehouse']     = ucfirst($get_filters->warehouse_code) .'-'. ucfirst($get_filters->warehouse_name) ;
				  $stock_requests[$key]['vehicle']       = ucfirst($get_filters->vehicle_number);
				  $stock_requests[$key]['status']        = ucfirst($get_filters->status);
				  $stock_requests[$key]['customer_name'] = ucfirst($get_filters->customer_name);
				  $stock_requests[$key]['id']            = $get_filters->id;
				}
			 
			 return Datatables::of($stock_requests)
				->addColumn('action', function ($stock_requests) {
				 $edit_button = '<div class="dropdown">
				  <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				   <i class="fas fa-ellipsis-v"></i> </button>
				  <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
				  <a class="dropdown-item" href="route/'.$stock_requests['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
				  <a class="dropdown-item" href="route_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
				 </a>';
				 return $edit_button;
				})
			 ->rawColumns(['action'])
			 ->make(true);
		   
		}  
	 }

   public function view($id)
	{
		
		 
		 $get_data = DB::table('tbl_route')
		 ->leftJoin('tbl_region', 'tbl_route.region_id', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_route.sub_region_id', '=', 'tbl_sub_region.id')
		->leftJoin('tbl_sales_area', 'tbl_route.sales_area_id', '=', 'tbl_sales_area.id')
		->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_vehicle', 'tbl_route.vehicle_id', '=', 'tbl_vehicle.id')

		->select('tbl_route.*', 'tbl_sales_area.sales_area_code','tbl_sales_area.sales_area_name','tbl_warehouse.warehouse_code',
		'tbl_warehouse.warehouse_name','tbl_vehicle.vehicle_code','tbl_vehicle.vehicle_number','tbl_region.region_code','tbl_region.region_name',
		'tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name')
		->where('tbl_route.id', '=', $id)
		->first();
		if (!is_object($get_data)) {
			return redirect(route('route_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Master_Configuration.route_view',compact('get_data'));
	}

   public function add()
    {
		$role=login_role_info();
		if($role->is_route_access==1)  
		 {
		    $distibutor =CustomerModel::where('status', '=', 'active')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->OrderByDesc('id')->get();
		 }
		else{
			$distibutor =CustomerModel::where('status', '=', 'active')->where('customer_type','=',2)->OrderByDesc('id')->get();
		 }
       
		$result =RouteModel::get()->sortByDesc('id')->first();
	  if($result=='')
	    {
		    $getcode = ManageCodeModel::where('id', 1)->first();
		    $last_code = $getcode->route_code;
	    }
	else
		{
			 $getcode = $result->route_code	;
			 $last_code = ++$getcode;
		}

			$warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')
			// ->where('warehouse_type', '=', 1);
			-> whereIn('warehouse_type', ['1', '0', '4']);

			 
		return view('Master_Configuration.route',compact('warehouse','last_code','distibutor'));
	}

  public function edit($id)
    {

		$role=login_role_info();
		if($role->is_route_access==1)  
		 {
		    $distibutor =CustomerModel::where('status', '=', 'active')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->OrderByDesc('id')->get();
		 }
		else{
			$distibutor =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type','=',2);
		 }
		$get_data=RouteModel::find($id);
		 if (!is_object($get_data)) {
			return redirect(route('route_list'))->with('successMessage', "No Record Found");
			  } 

		// $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type', '=', 1);
		$warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')
			// ->where('warehouse_type', '=', 1);
			-> whereIn('warehouse_type', ['1', '0', '4']);
		$vehicle =VehicleModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$salesarea =SalesAreaModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$last_code = $get_data->route_code;

		$veh_selected = DB::table('tbl_route')
		->leftjoin('tbl_vehicle','tbl_route.vehicle_id','=','tbl_vehicle.id')
		->select('tbl_route.*','tbl_vehicle.vehicle_number')
		->where('tbl_route.id','=',$id)->get()->first();
		
		 
		return view('Master_Configuration.route',compact('get_data','warehouse','vehicle' ,'salesarea','last_code','distibutor','veh_selected'));

    }

   public function save(Request $request)
    {
		//dd($request);
	  $data=new RouteModel;
	  if($request->updated_id)
	    {
			$data = RouteModel::find($request->updated_id);
			$data->route_code=$request->route_code;
			$data->route_name=$request->route_name;
			$data->route_description=$request->route_description;
			$data->sales_area_id=$request->sales_area_name;
			$data->region_id=$request->region_visible;
			$data->sub_region_id=$request->sub_region_visible;
			// $data->distibutor_id=$request->distibutor;
			$data->warehouse_id=$request->warehouse_name;
			$data->vehicle_id=$request->vehicle_number;
			$data->company_id= Session::get('company_id');
			$data->updated_user= Session::get('user_id');
			$data->status=$request->status;
			$sql=$data->save();
   
			if($sql)
				{
				 DB::table('tbl_vehicle')->where('id', $request->vehicle_id_name)
		             ->update(['is_assign' => '0']);
				}

			if($sql)
				{
				 DB::table('tbl_vehicle')->where('id', $request->vehicle_number)
		             ->update(['is_assign' => '1']);
				}

		    return redirect(route('route_list'))->with('successMessage','Route Updated Successfully');
	    }

	 else
    	{
			DB::beginTransaction();
			try{
				
			$data->route_code=$request->route_code;
			$data->route_name=$request->route_name;
			$data->route_description=$request->route_description;
			$data->sales_area_id=$request->sales_area_name;
			$data->distibutor_id=$request->distibutor;
			$data->warehouse_id=$request->warehouse_name;
			$data->region_id=$request->region_visible;
			$data->sub_region_id=$request->sub_region_visible;
			$data->vehicle_id=$request->vehicle_number;
			$data->created_user= Session::get('user_id');
			$data->company_id= Session::get('company_id');
			$data->status=$request->status;
			$sql=$data->save();

			if($sql)
				{
				 DB::table('tbl_vehicle')->where('id', $request->vehicle_number)
		             ->update(['is_assign' => '1']);
				}

				DB::commit();
				return redirect(route('route_list'))->with('successMessage','Route Added Successfully');
         
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('route_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('route_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('route_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
 
		}
    }
   public function get_warehouse_details($id,$edit_id)
    {
		$outlet_warehouse=WarehouseModel::get()->where('warehouse_type','=',1)->where('status', '=', 'active')->where('distributor','=',$id)->sortByDesc('id');
		?>
		 	 
		<?php
		foreach($outlet_warehouse as $warehousename)
		  {
			?>
			<option value="<?php echo $warehousename->id ?>" <?php if($warehousename->id == $id) { echo "selected"; } ?> ><?php echo $warehousename->warehouse_code." - ".$warehousename->warehouse_name; ?></option>
			<?php
		  }
	  }
   public function get_salesarea_details($id,$edit_id) 
	{
		$salesarea =SalesAreaModel::get()->where('status', '=', 'active')->where('warehouse_id','=',$id)->sortByDesc('id');
		// dd($salesarea);
		?>
		 	<option  value="" > </option>
		<?php
		foreach($salesarea as $sales)
		  {
			?>
			<option value="<?php echo $sales->id ?>" <?php if($sales->id == $id) { echo "selected"; } ?> ><?php echo $sales->sales_area_code." - ".$sales->sales_area_name; ?></option>
			<?php
		  }
	}
   public function get_vehicle_details($id,$edit_id)   
	{
		  
		$vehicle =VehicleModel::get()->where('status', '=', 'active')->where('warehouse_id','=',$id)->sortByDesc('id');
		?>
		<option  value="" > </option>
		<?php
		foreach($vehicle as $vehicle)   
		    {
			 ?>
			 <option value="<?php echo $vehicle->id ?>" <?php if($vehicle->id == $edit_id) { echo "selected"; } ?> >
			 <?php echo $vehicle->vehicle_code." - ".$vehicle->vehicle_number; ?></option>
			 <?php
			}
	}


	public function get_vehicle_1_edit($id,$vehicle_id)
	{
		 
	  $vehicle_select = VehicleModel::get()->where('status', '=', 'active')->where('id','=',$vehicle_id)->first();
	  
	  $vehicle_select1 = VehicleModel::get()->where('status', '=', 'active')
	  
	  ->where('warehouse_id','=',$id)->all();
	   
		?>
		<option value="">  </option>
		<option <?php { echo "selected"; } ?> value="<?php echo $vehicle_select->id ?>" ><?php echo $vehicle_select->vehicle_code." - ".$vehicle_select->vehicle_number; ?>  </option>   
		<?php
		foreach($vehicle_select1 as $vehicle)
		    {
			 ?>
			 
			 <option  value="<?php echo $vehicle->id ?>"  >
			 <?php echo $vehicle->vehicle_code." - ".$vehicle->vehicle_number; ?> </option>
			 <?php
			}
	}

public function get_warehouse_region_subregion($id)
	   { 
	   $material_master11 = DB::table('tbl_warehouse')
	   ->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
	   ->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
	    ->select('tbl_warehouse.region as region_id','tbl_region.region_code','tbl_region.region_name')
	   ->where('tbl_warehouse.id', '=', $id)
	   ->get()->all();
	   $region_idss = explode(",",$material_master11[0]->region_id);
		
	 $material_master10 =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_idss)->where('status', '=', 'active');
		 
	 ?>
	 <option value="">  </option>
	 
	 <?php
	 foreach($material_master10 as $regionnames)
	   {
		 ?>
		 <option value="<?php echo $regionnames->id ?>" <?php if($regionnames->id) { echo "selected"; } ?> >
		<?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
		  <?php		
	   }  
    }

  public function get_warehouse_subregion( $region_visibles)
     {
       $region_ids = explode(",",$region_visibles); 
	 // dd($region_ids); 
      $material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
	// dd($material_master1); 
        ?> 
		<option value="">  </option>
       <?php
     foreach($material_master1 as $subregionname)
	  {
	   ?>
		<option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
		<?php		
	  }  
  }

			public function get_region_edit($w_region,$id)
				{ 
				$material_master11 = DB::table('tbl_warehouse')
				->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
				->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
				->select('tbl_warehouse.region as region_id','tbl_region.region_code','tbl_region.region_name')
				->where('tbl_warehouse.id', '=', $id)
				->get()->all();
				$region_idss = explode(",",$material_master11[0]->region_id); 
				$material_master10 =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_idss)->where('status', '=', 'active'); 
				?>
				<option value="">  </option>
				<?php
				foreach($material_master10 as $regionnames)
				{
					?>
					<option value="<?php echo $regionnames->id ?>" <?php if($regionnames->id == $w_region) { echo "selected"; } ?> >
				<?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
					<?php		
				}  
			}

			public function get_sub_region_edit($w_sub_region,$w_region)
				{   
					//dd($w_sub_region,$w_region);
				$region_ids = explode(",",$w_region); 
				$material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
				// dd( $material_master1);
				?> 
				<option value="">  </option>
				<?php
				foreach($material_master1 as $subregionname)
				{
				?>
					<option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id == $w_sub_region) { echo "selected"; } ?> >
					<?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
				<?php		
				}  
			}

   public function get_warehouse_edit($id)
    {
		$get_data=DB::table('tbl_route')
			->select('tbl_route.warehouse_id')
			->where('tbl_route.status', '=', 'active')
			->where('tbl_route.id', '=', $id)
			->get()->first();

		$warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type', '=', 1);
		//dd($warehouse);
			?>
			<option  value="">     </option>
			<?php
		  foreach($warehouse as $warehousename)
		    {
				?>
				<option value="<?php echo $warehousename->id ?>" <?php if($warehousename->id == $get_data->warehouse_name) { echo "selected"; } ?> ><?php echo $warehousename->warehouse_code." - ".$warehousename->warehouse_name; ?></option>
				<?php
		    }
	}





	// 




	
public function report_tran()
{
	$customer_report=DB:: table('tbl_customer')
	->select('tbl_customer.customer_code','tbl_customer.id','tbl_customer.customer_name','tbl_customer.credit_limit','tbl_customer.credit_days','tbl_customer.customer_type','tbl_outstanding_details.customer_id','tbl_outstanding_details.amount_paid','tbl_outstanding_details.amount_outsatnding', DB::raw('sum(tbl_outstanding_details.amount_outsatnding) as total'))
	->leftjoin('tbl_outstanding_details','tbl_customer.id','=','tbl_outstanding_details.customer_id')
	->where('tbl_customer.status', '=', 'active')
	 ->groupBy('tbl_customer.customer_category')
	->get(); 
	$get_route=DB::table('tbl_route')
	->select('tbl_route.route_code','tbl_route.id','tbl_route.route_name')
	->where('tbl_route.status', '=', 'active')

	->get();

	return view('Report.route_transaction_customer_report',compact('customer_report','get_route'));
}


public function customer_report_ajax_list($customer_id)
{

	$html=''; 
	$customer_report=DB:: table('tbl_outstanding_details')
	
	->select('tbl_customer.customer_code','tbl_customer.id','tbl_customer.customer_name','tbl_customer.credit_limit','tbl_customer.credit_days','tbl_customer.customer_type','tbl_outstanding_details.customer_id','tbl_outstanding_details.amount_paid','tbl_outstanding_details.amount_outsatnding', DB::raw('sum(tbl_outstanding_details.amount_outsatnding) as total'))
	->leftjoin('tbl_customer','tbl_outstanding_details.customer_id','=','tbl_customer.id')
	->where('tbl_customer.status', '=', 'active')
	->whereIn('tbl_customer.id',explode(',',$customer_id)) 
	->groupBy('tbl_customer.id')
	->get(); 
     
  foreach($customer_report as $customer_reports )
	  {
		if($customer_reports->credit_limit <= '0')
		{
			
		$creditlimit='0.00';
		}	
		else
		{
		$creditlimit=$customer_reports->credit_limit;

		}
		if($customer_reports->total==0)
		{
			$total='0.00';
		}
		else
		{
			$total=$customer_reports->total;
		}
		if($customer_reports->credit_days==0)
		{
			$credit_days='0';
		}
		else
		{
			$credit_days=$customer_reports->credit_days;
		} 
		$persent='0.00';
		$formattedNum1='0.00';
		$formattedNum='0.00';
		if($creditlimit > '0' && $total > '0'  )
		{

		$persent= $total*100 /$creditlimit ; 
		$formattedNum=number_format(100-$persent,2);
		$formattedNum1 = number_format($persent, 2);
		
		}
	
			$html .= "<tr style='background-color: #fff;' class='text-black'>
					<td class='font-weight-bold  text-left'>".$customer_reports->customer_code."</td>
					<td class='font-weight-bold  text-left'>".$customer_reports->customer_name."</td>
					<td class='font-weight-bold  text-left'>".$creditlimit."</td>
					<td class='font-weight-bold  text-left'>".$credit_days."</td>
					<td class='font-weight-bold  text-left'>".$total."</td>
					<td class='font-weight-bold  text-left'>".$formattedNum." %</td>
					</tr>";
		
    }
		
		   if($html == '')
		   {
	        $i=6;
			$html .= "<tr style='background-color: #fff;font-weight:bold;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
           }
			$return['html'] = $html;
			echo json_encode($return);die;  

}

public function route_report_ajax_list($route_id)
{
	$html='';
	$customer_report=CustomerModel:: where('tbl_customer.status', '=', 'active')
	->where('tbl_customer.route_id',$route_id)
	->groupBy('tbl_customer.customer_category')
    ->get(); 
	foreach($customer_report as $key=> $cus)
		{

			$all_customer[$key] = $cus->id; 
			
	    }
	     $cusId=implode(",",$all_customer);
		
		?>
		   <option value=""> </option>  

        <option selected value="<?php echo $cusId; ?>">Select All</option>
	 
	<?php
    foreach($customer_report as $customer_reports)
	{
		?>
		<option value="<?php echo $customer_reports->id ?>"  ><?php echo $customer_reports->customer_code." - ".$customer_reports->customer_name; ?></option>
		<?php
	}

}

// public function route_report_ajax_fromdate($fromdate)
// {
// 	$fromdates=CustomerModel:: where('tbl_customer.status', '=', 'active')
// 	->where('tbl_customer.created_at', $fromdate)
//     ->groupBy('tbl_customer.customer_category')
//     ->get(); 
// 	dd($fromdates); 
// }
  
public function rtssrs_export(Request $request){   

   return Excel::download(new RouteTransactionsReportsExport($request->route1,$request->customer1), 'route_transactions_reports_exports.xlsx'); 
}
	// 

 }
