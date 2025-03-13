<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Models\CurrencyTypeModel;
use App\Exports\SalesDeliveryExport;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseModel;
use App\Models\LoginDetailsModels;
use App\Models\RouteModel; 
use Yajra\Datatables\Datatables;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\ReasonTypeModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;

class CompanyDeliveryController extends Controller
{
    
  public function list(Request $request)
   {
	 
	$role=login_role_info();
       
	if($role->is_route_access==1)
	{ 
	  $warehouseIds = explode(',', $role->warehouse_id);
	  $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
	  }else{
	  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();
	} 
	
	 return view('Company_Transaction.delivery_list',compact('warehouse'));
    }
	
	
	public function company_delivery_list_ajax(Request $request)
    {
		if ($request->ajax()) {
  
		$role = login_role_info();	
		$current_date=date("Y-m-d");	
		$where="";		
		if(count($request->all()) < 1)
		{
		  $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		}
  
		if($request->fromdate!='')
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		  }   
		 
		  
		  if($request->customer_id!='')
		  {
			$where .= "AND riheader.customer = '".$request->customer_id."'";
		  } 	
		if($request->warehouse!='')
		  {
			$where .= "AND riheader.warehouse = '".$request->warehouse."'";
		  } 
		  
		  if($role->is_route_access==1)
		  { 
			  $where .= "AND riheader.warehouse in(".$role->warehouse_id.")";
		  }
			 
		
		$get_data = DB::select("SELECT riheader.*, 
			customer.customer_code,customer.customer_name,
			order_no.company_order_number,order_no1.return_order_number,
			warehouse.warehouse_code,warehouse.warehouse_name,		
			currency.currency_notation,customer_typ.customer_type_name
			FROM tbl_company_delivery_header as riheader		
			LEFT JOIN tbl_customer as customer on riheader.customer=customer.id
			LEFT JOIN tbl_company_order_header as order_no on riheader.order_number=order_no.id	
			LEFT JOIN tbl_customer_type as customer_typ on riheader.customer_type=customer_typ.id
			LEFT JOIN tbl_return_order_header as order_no1 on riheader.return_number=order_no1.id	
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY riheader.id DESC "); 
          
			$array_data=array();
			foreach($get_data as $key=>$row)
			 {
				if($row->approval_status==1)
				 {
                   $app_status='Approved';
				 }
				elseif($row->approval_status==2)
				 {
                   $app_status='Rejected';
				 }
				else if($row->approval_status==0 || $row->approval_status=''){
				  $app_status='Pending';

				 }
				 
				$array_data[$key]['delivery_code']      	 = $row->company_delivery_number;
				$array_data[$key]['customer_type']    		 = ($row->customer_type_name );
				$array_data[$key]['customer']    			 = ucfirst($row->customer_name);
				$array_data[$key]['app_status']    			 = $app_status;
				$array_data[$key]['warehouse']  			 = $row->warehouse_name;
				$array_data[$key]['delivery_value'] 	 	 = $row->currency_notation .' '.number_format($row->total_delivery_value,2);
				$array_data[$key]['order_code'] 	 		 = ($row->order_type == 1 ? $row->company_order_number : ($row->order_type == 2 ? $row->return_order_number : ''));
				$array_data[$key]['id']         			 = $row->id;
			 } 
			 
			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="delivery_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="deliveryexport/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Export</i> </a> <a class="dropdown-item" href="deliveryexport_pdf/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF</i> </a> </ul>  </div>';
 
			return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);

			}	
 
    }
	  
   public function add()
	{ 
        $role=login_role_info();
        if($role->is_route_access==1)
		{
			$distibutor=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
		}
		else{
			$distibutor=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->get();
		}

		 
			if($role->is_route_access==1)
			{ 
        	 $warehouseIds = explode(',', $role->warehouse_id);
			$warehouse_direct=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
				}else{
			$warehouse_direct =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1,4])->OrderByDesc('id')->get();
			} 
		 
		$user_id=Session::get('user_id');	  
		$result = DB::table('tbl_company_delivery_header')
		 ->select('tbl_company_delivery_header.company_delivery_number','tbl_company_delivery_header.id')->get()->sortByDesc('id')->first();
 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->delivery_order_no;
		  }
		else
		  {
			$getcode = $result->company_delivery_number; 
			$last_code = ++$getcode;
		  }

			$material_master = DB::table('tbl_material_master')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
				->get()->all();
			 
			$material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		    $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=',3);
	        $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();
            $distribution_type =CustomerTypeModel::Where('id','!=','1')->where('status', '=', 'active')->get()->all();
		   
			return view('Company_Transaction.delivery',compact('last_code','distribution_type','material_master','material_category','material','login_user','distibutor','warehouse_direct'));
 
	 }

	 public function get_seles_direct_customer_return_list($warehouse_id)        
    {
      $warehouse =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_id','=',$warehouse_id)->get(); 
      ?>
      <option  value=""> </option>
      <?php 
        foreach($warehouse as $cashcustomer)
        {
          ?>
          <option value="<?php echo $cashcustomer->id ?>"  ><?php echo $cashcustomer->customer_code.' - '.$cashcustomer->customer_name ?></option>	
          <?php		
        }
        
    }
	
	public function get_order_number($id,$cust_id)
     {
		// dd($id,$cust_id);
		 if($id==1)
		 {
		$get_data1 =DB::table('tbl_company_order_header')
		->leftJoin('tbl_customer', 'tbl_company_order_header.customer_id', '=', 'tbl_customer.id')
		->select('tbl_company_order_header.*','tbl_customer.customer_name','tbl_customer.customer_code')->where('tbl_company_order_header.is_deliver', '=', '0')
		->where('tbl_company_order_header.customer_id', '=', $cust_id)
		->where('tbl_company_order_header.approval_status', '=', '1')
		->orderBy('tbl_company_order_header.company_order_number' , 'desc')
		->get()->all();
	 
		?>
			<option value=""> </option>
			<?php
					foreach($get_data1 as $order_name)
					{
						?>
			<option value="<?php echo $order_name->id ?>">
				<?php echo $order_name->company_order_number .' ( '. $order_name->customer_code.' - '. $order_name->customer_name .')'?> </option>
			<?php		
		   }
		  }
		   else{
			     $get_data1 =DB::table('tbl_return_order_header')
				->leftJoin('tbl_customer', 'tbl_return_order_header.customer_id', '=', 'tbl_customer.id')
				->select('tbl_return_order_header.*','tbl_customer.customer_name','tbl_customer.customer_code')->where('tbl_return_order_header.is_deliver', '=', '0')
				->where('tbl_return_order_header.customer_id', '=', $cust_id)
				->where('tbl_return_order_header.approval_status', '=', '1')
				->orderBy('tbl_return_order_header.return_order_number' , 'desc')
				->get()->all();
				  
				?>
				<option value=""> </option>
				<?php
								foreach($get_data1 as $order_name1)
								{
									
									?>
				<option value="<?php echo $order_name1->id ?>">
					<?php echo $order_name1->return_order_number .' ( '. $order_name1->customer_code.' - '. $order_name1->customer_name .')' ?>
					</option>
				<?php		
				  }
			  
		      }
		
	 }
	  
	public function get_order_number_details($id,$return,$cust_type,$distibutor_id,$custommer_id)
	 {
		 
		$role=login_role_info();
		if($return==1)	{
		$order_name =DB::table('tbl_company_order_header')
		->leftJoin('tbl_customer', 'tbl_company_order_header.customer_id', '=', 'tbl_customer.id')
		->select('tbl_company_order_header.*','tbl_company_order_header.company_order_number','tbl_customer.customer_name','tbl_customer.customer_code')->where('tbl_company_order_header.order_type_id', '=',$return)
		->where('tbl_company_order_header.customer_id', '=',$custommer_id)
		->where('tbl_company_order_header.is_deliver', '=', '0')
		->where('tbl_company_order_header.approval_status', '=', '1')
		//->orderBy('tbl_company_order_header.company_order_number' , 'desc')
		->get()->all();
    	 
	    $get_data =DB::table('tbl_company_order_header')		
	    ->select('tbl_company_order_header.*')->where('tbl_company_order_header.id', '=',$id)->get()->first();
	   
		$get_data_details =DB::table('tbl_company_order_detail')	  
		  ->leftJoin('tbl_material_master', 'tbl_company_order_detail.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_company_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
		  ->select('tbl_company_order_detail.*','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_material_master.vat as material_vat','tbl_material_master.excise as material_excise','tbl_material_master.material_category_new_id as material_category_id','tbl_material_master.brand as brand_id','tbl_unit_of_measurement.unit_notation')->where('tbl_company_order_detail.header_id', '=', $id)
		  ->orderBy('tbl_material_master.material_name', 'asc')->get()->all();
		 
		  
		}else{
		       $order_name  =DB::table('tbl_return_order_header')
		     ->leftJoin('tbl_customer', 'tbl_return_order_header.customer_id', '=', 'tbl_customer.id')
		      ->select('tbl_return_order_header.*','tbl_return_order_header.return_order_number','tbl_customer.customer_name','tbl_customer.customer_code')
			  ->where('tbl_return_order_header.customer_id', '=',$custommer_id)
			  ->where('tbl_return_order_header.is_deliver','=','0')
			  ->where('tbl_return_order_header.approval_status', '=', '1')
			 // ->orderBy('tbl_return_order_header.return_order_number' , 'desc')
			  ->get()->all();
		     
	        $get_data  =DB::table('tbl_return_order_header')		
	         ->select('tbl_return_order_header.*')->where('tbl_return_order_header.id', '=',$id)->get()->first();
            
		    $get_data_details  =DB::table('tbl_return_order_detail')	  
		     ->leftJoin('tbl_material_master', 'tbl_return_order_detail.material_id', '=', 'tbl_material_master.id')
		     ->leftJoin('tbl_unit_of_measurement', 'tbl_return_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
		      ->select('tbl_return_order_detail.*','tbl_material_master.material_name','tbl_material_master.vat as material_vat','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_material_master.excise as material_excise','tbl_material_master.brand as brand_id','tbl_material_master.material_category_new_id as material_category_id')->where('tbl_return_order_detail.header_id','=', $id)
			  ->orderBy('tbl_material_master.material_name', 'asc')
			  ->get()->all();
			 
		}
		
		 $distibutor =CustomerModel::where('customer_type', '=',2)->where('status', '=', 'active')->get(); 
		 
            $customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',$cust_type)->where('status', '=', 'active');
			$distribution_type =CustomerTypeModel::whereIn('id',[3])->where('status', '=', 'active')->get();
		  $reason =ReasonTypeModel::all()->sortByDesc('id');
		  $material_details=MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=',3);
		 
		  $user_id=Session::get('user_id');
	
		  $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
			  
		  $user_id=Session::get('user_id');
  
			$result = DB::table('tbl_company_delivery_header')
			->select('tbl_company_delivery_header.company_delivery_number','tbl_company_delivery_header.id')
			->where('tbl_company_delivery_header.order_type', '=', $return)
			->get()->first();
			
	       if($result=='')  
			 {
			   if($return=='1')
				 {
				   $getcode = ManageCodeModel::where('id', 1)->first();
				   $last_code = $getcode->delivery_order_no;
				 }
               else{
					  $getcode = ManageCodeModel::where('id', 1)->first();
					  $last_code = $getcode->delivery_return_order_number;
				   }
		         
			  }
		    else{
		          $getcode = DB::table('tbl_company_delivery_header')
                            ->select('tbl_company_delivery_header.company_delivery_number')
			                ->where('tbl_company_delivery_header.order_type', '=', $return)->get()->last();
							
		          $last_code = ++$getcode->company_delivery_number;
		        }
		
          $material_master = DB::table('tbl_material_master')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
			->orderBy('tbl_material_master.material_name', 'asc')
			->get()->all();
			
		     $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
	         $material =MaterialMasterModel::where('status', '=', 'active')
			 ->where('material_types_id', '=', 3)
			 ->orderBy('material_name', 'asc') // Replace 'asc' with 'desc' for descending order
			 ->get();
		   
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		
			return view('Company_Transaction.delivery',compact('last_code','material_master','material_category','material','login_user','get_data','get_data_details','reason','order_name','return','distibutor','customer','distribution_type'));
			
	 }
		
	public function get_material()
	 {

		$material = MaterialMasterModel::where('unit_price', '>', 0)
		->where('status', '=', 'active')
		->where('material_types_id', '=', 3)
		->orderBy('material_name', 'asc') // Replace 'asc' with 'desc' for descending order
		->get(); 
		 ?>
		<option value=""> </option>
		<?php
				foreach($material as $material_name)
				{
					?>
		<option value="<?php echo $material_name->id ?>">
			<?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>
		<?php		
		  }		
					//return response()->json($get_data);		
	  }
		   
	 public function get_material_detailsUom1($id,$row)
	  {
		 $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		 t1.alt_uom) WHERE t1.`id`='.$id.'');				
		 $get_material_price=MaterialMasterModel::find($id);				
		 $alt_unit_price = explode(",",$get_material_price->alt_unit_price);				
		 //dd($alt_unit_price);	
		 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
	
		 foreach($material_master as $key=>$data)
		   {				
			 ?>
				<option <?php if($data->id == $material->uom)  echo 'selected'; ?> value="<?php echo $data->id; ?>">
					<?php echo $data->unit_notation; ?></option>
				<?php				 
		   }
	 }
	public function get_material_price($id,$val)
	{	 
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	     
		$alt_uom = explode(",",$material->alt_uom);				   
		$key = array_search($id, $alt_uom);				   
		$alt_unit_price = explode(",",$material->alt_unit_price);
		// print_r($alt_unit_price);
		echo $alt_unit_price[$key];
	
	}
		
	public function save(Request $request)
	{
		 
		$company_details=Company_details();   
		$current = Carbon::now();
		$user_id=Session::get('user_id'); 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->first();
			
			$final_array=array();
		DB::beginTransaction();
		try{

			if($request->order_typehidden=='1'){

				$get_cust =DB::table('tbl_company_order_header')		        
				->select('tbl_company_order_header.customer_id','tbl_company_order_header.warehouse_id','tbl_company_order_header.delevary_date',
				'tbl_company_order_header.distribution_type_id','tbl_company_order_header.tin_no','tbl_company_order_header.remark')
				->where('tbl_company_order_header.id', '=',$request->order_number)->where('tbl_company_order_header.is_deliver', '=', '0')
				->get()->first();				
				
				DB::table('tbl_company_order_header')
				->where('id', $request->order_number)
				->update([
					'is_deliver' => '1',
					'status' => '1'
				]); 

				$distributor_id=null;
				if($request->customer_type=='2')
				{
					$distributor_id=$request->distributor; 
				}
			
					$data3=array(

					'company_delivery_number'      =>  $request->company_delivery_number,
					'currency'                     =>  $login_user->currency_id,
					'order_number'                 =>  $request->order_number,
					'customer_type'                =>  $request->customer_type,
					'distributor_id'               =>  $distributor_id,
					'delivery_date'                =>  $get_cust->delevary_date,
					'customer'                     =>  $get_cust->customer_id,
					'warehouse'                    =>  $get_cust->warehouse_id,
					'distribution_type'            =>  $get_cust->distribution_type_id,
					'tin_no'                       =>  $get_cust->tin_no,
					'remark'						=>  $get_cust->remark,
					'pricing_plan_id'              =>  $request->pricing_plan_applied,
					'order_type'                   =>  $request->order_typehidden,
					'total_gross'                  =>  $request->gross_amount_totali,
					'net_total_amount'             =>  $request->net_amount_totali,
					'total_excise'                 =>  $request->excise_amount_totali,
					'total_vat'                    =>  $request->vat_amount_totali,
					'total_discount'              =>  $request->discount_amount_totali,
					'total_delivery_value'        =>  $request->gross_amount_totali,
					// 'footer_total'                =>  $request->footer_totali, 
					'created_at'                  =>  $current,
					'created_user'                =>  $user_id,
					'company_id'                  =>  $user_id,
					'vat_flag'                    =>  $request->vat_flag_store, 

					);
					
				$header_id =DB::table('tbl_company_delivery_header')->insertGetId($data3);
			
			}
			$current_moving_price=null;
			$finance_total=0;	
			if($request->order_typehidden=='2'){
				
				$get_cust1 =DB::table('tbl_return_order_header')		        
				->select('tbl_return_order_header.customer_id','tbl_return_order_header.warehouse_id','tbl_return_order_header.delevary_date',
				'tbl_return_order_header.distribution_type_id','tbl_return_order_header.tin_no','tbl_return_order_header.remark','tbl_return_order_header.total_discount','tbl_return_order_header.net_total_amount','tbl_return_order_header.total_excise','tbl_return_order_header.total_vat','tbl_return_order_header.total_order_value')
				->where('tbl_return_order_header.id', '=',$request->return_number)
				->where('tbl_return_order_header.is_deliver', '=', '0')
				->get()->first();
        
				
				DB::table('tbl_return_order_header')
				->where('id', $request->return_number)
				->update([
						'is_deliver' 	=> '1',
						'status' 		=> '1'
				]);  
			
				$distributor_id=null;

				if($request->customer_type=='2'){

					$distributor_id=$request->distributor; 
				}
				// dd($request);
				$data4=array(

				'company_delivery_number'    	=>  $request->company_delivery_number,
				'currency'                    	=>  $login_user->currency_id,
				'return_number'               	=>  $request->return_number,
				'customer_type'               	=>  $request->customer_type,
				'distributor_id'              	=>  $distributor_id,
				'remark'						=>  $get_cust1->remark,
				'delivery_date'                	=>  $get_cust1->delevary_date,
				'customer'                     	=>  $get_cust1->customer_id,
				'warehouse'                    	=>  $get_cust1->warehouse_id,
				'distribution_type'            	=>  $get_cust1->distribution_type_id,
				'tin_no'                       	=>  $get_cust1->tin_no,
				'order_type'                   	=>  $request->order_typehidden,
				'net_total_amount'             	=>  $request->net_amount_totali,
				'total_excise'                 	=>  $request->excise_amount_totali,
				'total_delivery_value'         	=>  $request->gross_amount_totali,
				'total_gross'                  	=>  $request->gross_amount_totali,
				'total_vat'                  	=>  $request->vat_amount_totali,
				'created_at'                  	=>  $current,
				'created_user'                	=>  $user_id,
				'company_id'                    =>  $user_id,
				'vat_flag'                      =>  $request->vat_flag_store, 

				);  
				    // dd($data4);

				$header_id1 =DB::table('tbl_company_delivery_header')->insertGetId($data4);
				
			} 

			if($request->order_typehidden=='2'){
					
				foreach($request['material_name'] as $key => $n){

					if($request->quantity[$key ]!=''){

						$data2=array(
						'material_id' 	=> $request->material_name[$key ],
						'header_id'     => $header_id1,
						'uom'           => $request->uom[$key ],
						'unite_price'   => $request->price[$key ],
						'gross_total'   => $request->gross[$key ],
						'vat'           => $request->vat[$key ],
						'excise'        => $request->excise[$key ],
						'net_amount'    => $request->net_amount[$key ], 
						'discount'      => $request->discount[$key ],
						'discount_id'   => $request->discount_id[$key ], 
						'total'         => $request->total[$key ],
						'quantity'      => $request->quantity[$key ],
						'return_type'   => 0,
						'resion'        => 0                                                                       ,
						'base_qty'      => $request->packing_size[$key ],
						'created_at'    => $current,

						);

						DB::table('tbl_company_delivery_detail')->insert($data2);
							
						// stock operation
						// $stock = DB::table('tbl_warehouse_stock')
						// ->where('tbl_warehouse_stock.warehouse_id','=',$get_cust1->warehouse_id)
						// ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
						// ->get()->all();
							
						// $count=count($stock);

						// 	$stock = DB::table('tbl_warehouse_stock')
						// 	->where('tbl_warehouse_stock.warehouse_id','=',$get_cust1->warehouse_id)
						// 	->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key ])
						// 	->get()->all(); 
						
						//   $count=count($stock);
					
						// 	if($count>0)
						// 		{
						// 		if($stock[0]->qty >= $request->packing_size[$key ])
						// 		{ 
						// 		// increamenting from 2nd warehouse
						// 		$query = DB::table('tbl_warehouse_stock')
						// 		->where('warehouse_id', $get_cust1->warehouse_id)
						// 		->where('material_id','=',$request->material_name[$key ]);
						// 		$query->decrement('qty',$request->packing_size[$key ]); 

						// 		$moving_price = DB::table('tbl_warehouse_stock')
						// 		->where('warehouse_id', $get_cust1->warehouse_id)
						// 		->where('material_id','=',$request->material_name[$key ])->get()->first();
								   
						// 		$current_inventory=($moving_price->inventory_value)-round($request->price[$key ]*$request->packing_size[$key ],2);
						// 			$current_moving_price=$moving_price->moving_average_price;
									  
						// 	   if($company_details->moving_average_price=='1'){
						// 		   DB::table('tbl_warehouse_stock')
						// 		   ->where('warehouse_id', $get_cust1->warehouse_id)
						// 		   ->where('material_id','=',$request->material_name[$key ])
						// 		   ->update(
						// 			   [
						// 				   'moving_average_price' => $current_moving_price,
						// 				   'inventory_value' => $current_inventory,
						// 			   ]);
														
						// 			$moving_average_prices=array(
						// 				'source'                 => 'Delicery',
						// 				'is_opening_stock'       => '0',
						// 				'warehouse_id'           => $get_cust1->warehouse_id,
						// 				'item_id'                => $request->material_name[$key ],
						// 				'qty'                    => $request->packing_size[$key ],
						// 				'current_stock'          => $moving_price->qty,
						// 				'operation'              => 'Decrement',
						// 				'header_id'              =>  $header_id1,
						// 				'standard_price'         => $request->price[$key ],
						// 				'last_moving_price'      => $moving_price->moving_average_price,
						// 				'current_moving_price'   => $current_moving_price,
						// 				'last_inventory_value'   => $moving_price->inventory_value,
						// 				'current_inventory_value'=> $current_inventory,
						// 				'date'                   => $current,
						// 				'created_at'             => $current,
						// 				);
		
						// 				DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
						// 			   }

						// 		}
						// 		else{
						// 			DB::rollback();
						// 		return redirect(route('delivery_list'))->with('alertMessage','No record found!');

						// 		}
								 
						// 		}

						} 

					// 	if($company_details->moving_average_price=='1'){
					// 		if($current_moving_price){
					// 			$current_moving_price=$current_moving_price;
					// 		}else{
					// 			$current_moving_price=$request->price[$key ];
					// 		}
					// 	}else{
					// 		$current_moving_price=$request->price[$key ];
					// 	}
		
					// 	$data6=array(
		
					// 		'gl_id' 	=> '31',
					// 		'credit'    => $current_moving_price* $request->packing_size[$key ],
					// 		'debit'     => 0,
					// 		'mat_id'     => $request->material_name[$key ],
					// 	); 
		
					// 	$data7=array(
		
					// 		'gl_id'    	=> '194',
					// 		'debit'    	=> $current_moving_price* $request->packing_size[$key ], 
					// 		'credit'   	=> 0,
					// 		'mat_id'     => $request->material_name[$key ],
					// 	);  
					// 	$finance_total= ($current_moving_price* $request->packing_size[$key ])+$finance_total;
					//   array_push($final_array ,$data7,$data6);


					}
					
				}	

				
				if($request->order_typehidden=='1'){

					foreach($request['material_name'] as $key => $n){

						if($request->quantity[$key ]!=''){

							$data2=array(
							'material_id' 	=> $request->material_name[$key ],
							'header_id'     => $header_id,
							'uom'           => $request->uom[$key ],
							'unite_price'   => $request->price[$key ],
							'gross_total'   => $request->gross[$key ],
							'vat'           => $request->vat[$key ],
							'excise'        => $request->excise[$key ],
							'total'         => $request->total[$key ],
							'net_amount'    => $request->net_amount[$key ],
							'quantity'      => $request->quantity[$key ],
							'discount'      => $request->discount[$key ],
							'discount_id'   => $request->discount_id[$key ],
							'return_type'   => 0,
							'resion'        => 0,
							'base_qty'      => $request->packing_size[$key ],
							'created_at'    => $current,
							);

							DB::table('tbl_company_delivery_detail')->insert($data2);
							
							
							// stock operation
							// $stock = DB::table('tbl_warehouse_stock')
							// ->where('tbl_warehouse_stock.warehouse_id','=',$get_cust->warehouse_id)
							// ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
							// ->get()->all();
								
							// $count=count($stock);
							// if($count>0){

							// 	// reducing from 1st warehouse
							// 	$query = DB::table('tbl_warehouse_stock')
							// 	->where('warehouse_id', $get_cust->warehouse_id)
							// 	->where('material_id','=',$request->material_name[$key]);
								
							// 	$query->decrement('qty',$request->packing_size[$key]);

								
							// 	$moving_price = DB::table('tbl_warehouse_stock')
							// 	->where('warehouse_id', $get_cust->warehouse_id)
							// 	->where('material_id','=',$request->material_name[$key ])->get()->first();
								   
							// 	$current_inventory=($moving_price->inventory_value)-round($request->price[$key ]*$request->packing_size[$key ],2);
							// 		$current_moving_price=$moving_price->moving_average_price;
									  
							//    if($company_details->moving_average_price=='1'){
							// 	   DB::table('tbl_warehouse_stock')
							// 	   ->where('warehouse_id', $get_cust->warehouse_id)
							// 	   ->where('material_id','=',$request->material_name[$key ])
							// 	   ->update(
							// 		   [
							// 			   'moving_average_price' => $current_moving_price,
							// 			   'inventory_value' => $current_inventory,
							// 		   ]);
														
							// 		$moving_average_prices=array(
							// 			'source'                 => 'Delicery',
							// 			'is_opening_stock'       => '0',
							// 			'warehouse_id'           => $get_cust->warehouse_id,
							// 			'item_id'                => $request->material_name[$key ],
							// 			'qty'                    => $request->packing_size[$key ],
							// 			'current_stock'          => $moving_price->qty,
							// 			'operation'              => 'Decrement',
							// 			'header_id'              =>  $header_id,
							// 			'standard_price'         => $request->price[$key ],
							// 			'last_moving_price'      => $moving_price->moving_average_price,
							// 			'current_moving_price'   => $current_moving_price,
							// 			'last_inventory_value'   => $moving_price->inventory_value,
							// 			'current_inventory_value'=> $current_inventory,
							// 			'date'                   => $current,
							// 			'created_at'             => $current,
							// 			);
		
							// 			DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
							// 		   }
									
							// }
								
						} 

					// 	if($company_details->moving_average_price=='1'){
					// 		if($current_moving_price){
					// 			$current_moving_price=$current_moving_price;
					// 		}else{
					// 			$current_moving_price=$request->price[$key ];
					// 		}
					// 	}else{
					// 		$current_moving_price=$request->price[$key ];
					// 	}
		
					// 	$data6=array(
		
					// 		'gl_id' 	=> '31',
					// 		'credit'    => $current_moving_price* $request->packing_size[$key ],
					// 		'debit'     => 0,
					// 		'mat_id'     => $request->material_name[$key ],
					// 	); 
		
					// 	$data7=array(
		
					// 		'gl_id'    	=> '194',
					// 		'debit'    	=> $current_moving_price* $request->packing_size[$key ], 
					// 		'credit'   	=> 0,
					// 		'mat_id'     => $request->material_name[$key ],
					// 	);  
					// 	$finance_total= ($current_moving_price* $request->packing_size[$key ])+$finance_total;
					//   array_push($final_array ,$data7,$data6);
					}
				
				}

				$current_now=Carbon::now();
		// 		$financial_year = financial_year();
				 
		// 		$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
			   
        //   if($financial_dates){

		// 		//finance data store in explode  Company_wise_menu()
		// 		$finace = explode(',', $login_user->menu_id);  

		// 		//finance junral entry data store 
		// 		if(in_array("22", $finace)){ 

		// 			$gl_master = DB::table('tbl_gl_master')
		// 			->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
		// 			->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
		// 			->where('customer_gl','=', $request->customer_id)
		// 			->first();
		// 			//dd($gl_master);

		// 			//gl master customer id get in data insert 
		// 			if($gl_master!=''){  

		// 				$result = DB::table('tbl_journal_entry_header')
		// 				->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 

		// 				if($result==''){

		// 					$getcode = ManageCodeModel::where('id', 1)->first();
		// 					$last_codess = $getcode->journal_code;

		// 				}else{

		// 					$getcode = $result->journal_code; 
		// 					$last_codess = ++$getcode;
		// 				}
							
		// 					$j_e_date=date("Y-m-d");  
		// 					$date=date_create($j_e_date);

		// 				if($request->order_typehidden=='1'){

		// 					$total_amount = 0;
							
		// 					$total_amount = $request->net_amount_totali + ($request->excise_amount_totali) + ($request->vat_amount_totali) ;
						
		// 					$total_debit = 0;
		// 					$total_credit = 0;
		// 			//	dd($total_amount, $request->gross_amount_totali);
		// 					//finance tbl j entery insert   
		// 					$data6=array(
		// 						'journal_code'       	=>  $last_codess,
		// 						'journal_date'       	=>  $j_e_date,
		// 						'remark'				=>	$get_cust->remark,
		// 						'currency'           	=>  $login_user->currency_id,
		// 						'company_id'         	=>  $login_user->company_id, 
		// 						'total_dr'       		=>  $finance_total, 
		// 						'total_cr'          	=>  $finance_total,
		// 						'created_at'         	=> 	$current,
		// 						'entered_by'         	=> 	$user_id,
		// 						'approved_by'     	    =>  $user_id, 
		// 						'approved_date'			=>  $j_e_date,
		// 						'status'		        =>	'approved', 
		// 						'transaction_code'      => 	$request->company_delivery_number,
		// 						'transaction_id'	    =>	$header_id,
		// 						'transaction_source'    =>  'Order Delivery',
		// 						'created_user'          =>  $user_id,

		// 					);

		// 					$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
							

		// 					//updated in credit tbl 
		// 					DB::table('tbl_company_delivery_header')
		// 					->where('id',$header_id)  
		// 					->update(['jv_id' 		=> $header,
		// 					'journal_entry_code'    =>  $last_codess,
		// 					'journal_entry_date'    =>   $j_e_date]); 

		// 					foreach($final_array as $k => $final){
			 
		// 						$data7=array( 
		// 							'header_id'   	 	=>  $header, 
		// 							'gl_id'		 	 	=> 	$final['gl_id'] ,
		// 							'debit' 		 	=>  $final['debit'] ,
		// 							'credit' 		 	=>  $final['credit'] , 
		// 							'created_at'      	=> $current,
		// 							'cost_center_id'  	=> 	null,
		// 							'is_approve' 		=> '1',
		// 							'post_reference'  	=> $request->company_delivery_number .'/'. $j_e_date .'/'. 'Order Delivery',
		// 						);
			
		// 						$total_debit	+=  $final['debit'];
		// 						$total_credit	+=  $final['credit'];
			
		// 						DB::table('tbl_journal_entry_details')->insert($data7);
		// 					}

						 

		// 				}
		// 				else if($request->order_typehidden=='2'){

		// 					//dd($request->order_typehidden=='2');
		// 					$total_amounts = 0;
		// 					$total_amounts = $request->net_amount_totali + $request->excise_amount_totali + $request->vat_amount_totali ;
							
		// 					// $total_amounts = $request->net_amount_totali+$request->excise_amount_totali;
		// 				//    dd( $request->gross_amount_totali);
		// 					$total_debit = 0;
		// 					$total_credit = 0;
						 
		// 					//finance tbl j entery insert   
		// 					$data98=array(
		// 						'journal_code'       	=>  $last_codess,
		// 						'journal_date'       	=>  $j_e_date,
		// 						'remark'				=>	$get_cust1->remark,
		// 						'currency'           	=>  $login_user->currency_id,
		// 						'company_id'         	=>  $login_user->company_id, 
		// 						'total_dr'       		=>  $request->gross_amount_totali, 
		// 						'total_cr'          	=>  $total_amounts,
		// 						'created_at'         	=> 	$current,
		// 						'entered_by'         	=> 	$user_id,
		// 						'approved_by'     	    =>  $user_id, 
		// 						'approved_date'			=>  $j_e_date,
		// 						'status'		        =>	'approved', 
		// 						'transaction_code'      => 	$request->company_delivery_number,
		// 						'transaction_id'	    =>	$header_id1,
		// 						'transaction_source'    =>  'Return Delivery',
		// 						'created_user'          =>  $user_id,

		// 					);
		// 					//  dd($data98);
		// 					$header =DB::table('tbl_journal_entry_header')->insertGetId($data98);   
							

		// 					//updated in credit tbl 
		// 					DB::table('tbl_company_delivery_header')
		// 					->where('id',$header_id1)  
		// 					->update(['jv_id' 		=> $header,
		// 					'journal_entry_code'    =>  $last_codess,
		// 					'journal_entry_date'    =>   $j_e_date]); 

		// 					foreach($final_array as $k => $final){
			 
		// 						$data7=array( 
		// 							'header_id'   	 	=>  $header, 
		// 							'gl_id'		 	 	=> 	$final['gl_id'] ,
		// 							'debit' 		 	=>  $final['debit'] ,
		// 							'credit' 		 	=>  $final['credit'] , 
		// 							'created_at'      	=> $current,
		// 							'cost_center_id'  	=> 	null,
		// 							'is_approve' 		=> '1',
		// 							'post_reference'  	=> $request->company_delivery_number .'/'. $j_e_date .'/'. 'Order Delivery',
		// 						);
			
		// 						$total_debit	+=  $final['debit'];
		// 						$total_credit	+=  $final['credit'];
			
		// 						DB::table('tbl_journal_entry_details')->insert($data7);
		// 					}
		// 					DB::table('tbl_journal_entry_header')
		// 					->where('id',$header)  
		// 					->update(['total_dr'    =>  $total_debit, 
		// 					'total_cr'          	=>  $total_credit]);  
							 
		// 				}else{
		// 					DB::rollback();
		// 					return redirect(route('delivery_list'))->with('alertMessage','No record found!');
		
		// 				}
                           
		// 					if($total_debit != $total_credit){
		// 						DB::rollback();
		// 						return redirect(route('delivery_list'))->with('alertMessage','Delivery not save because Debit and Credit value is not same!');
		
		
		// 					}else{
		// 						DB::commit();
		// 						return redirect(route('delivery_list'))->with('successMessage',$request->company_delivery_number.' '.'Delivery Note Saved Successfully');
		
		// 					}
						 
						 

		// 			}else{
		// 				DB::commit();
		// 				return redirect(route('delivery_list'))->with('successMessage',$request->company_delivery_number.' '.'Delivery Note Saved Successfully');

		// 			}


		// 		}
		// 		else{
		// 			DB::commit();
		// 				return redirect(route('delivery_list'))->with('successMessage',$request->company_delivery_number.' '.'Delivery Note Saved Successfully');

		// 		}
		// 	}
		// 	else
		// 	{
		// 		DB::rollback();
		// 		return redirect(route('delivery_list'))->with('alertMessage', "The current date is NOT within the financial year" ); 
	
		// 	}

						DB::commit();
						return redirect(route('delivery_list'))->with('successMessage',$request->company_delivery_number.' '.'Delivery Note Saved Successfully');

		}catch (\Exception $exception) {

			DB::rollback(); 
			if ($exception->getCode() == 23000)
				 {
					return redirect(route('delivery_list'))->with('alertMessage', "Please Reload The Page And Try Again" ); 
				 }
				else
				 {
					return redirect(route('delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);

				 }

		}catch (\Throwable $exception) {
			DB::rollback();
		  
			return redirect(route('delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again."); 
		}

    }
	  
	 public function view($id)
      { 
			$user_id=Session::get('user_id');
			$get_data =DB::table('tbl_company_delivery_header')				
			->leftJoin('tbl_customer', 'tbl_company_delivery_header.customer', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_company_delivery_header.warehouse', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_customer_type', 'tbl_company_delivery_header.customer_type', '=', 'tbl_customer_type.id')
		     ->leftJoin('tbl_currency_type', 'tbl_company_delivery_header.currency', '=', 'tbl_currency_type.id')
			 ->leftJoin('tbl_user', 'tbl_company_delivery_header.created_user', '=', 'tbl_user.id')
			 ->select('tbl_company_delivery_header.*','tbl_customer.customer_name','tbl_customer.customer_code',
			'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_user.first_name','tbl_customer_type.customer_type_name','tbl_customer_type.customer_type_code','tbl_currency_type.currency_notation')->where('tbl_company_delivery_header.id', '=',$id)->get()->first();
			 
if (!is_object($get_data)) {
  return redirect(route('delivery_list'))->with('successMessage', "No Record Found");
    } 


			 $distributer = DB::table('tbl_customer')
			 ->where('tbl_customer.id','=',$get_data->distribution_type)
			 ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code','tbl_customer.customer_name')
			  ->get()->first();	 
			$get_data_details =DB::table('tbl_company_delivery_detail')
  
			   ->leftJoin('tbl_material_master', 'tbl_company_delivery_detail.material_id', '=', 'tbl_material_master.id')
			   ->leftJoin('tbl_unit_of_measurement', 'tbl_company_delivery_detail.uom', '=', 'tbl_unit_of_measurement.id')
			   ->leftJoin('tbl_reason_type', 'tbl_company_delivery_detail.resion', '=', 'tbl_reason_type.id')
	  
			  ->select('tbl_company_delivery_detail.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_company_delivery_detail.header_id', '=', $id)
			  ->orderBy('tbl_material_master.material_name', 'asc')
			  ->get()->all();
		  
         
			$login_user = DB::table('tbl_user')
			  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			  ->where('tbl_user.id', '=', $user_id)
			  ->get()->first();			  
	
		 
			$reason =ReasonTypeModel::all()->sortByDesc('id');
	
		return view('Company_Transaction.delivery_view',compact('get_data','get_data_details','login_user','reason','distributer'));
	
	  }
		
	 public function get_material_alt_packing_size($id,$val)
      {
	 
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        
		$alt_uom = explode(",",$material->alt_uom);
	   
		$key = array_search($id, $alt_uom);
	   
		$alt_alt_packing_size = explode(",",$material->alt_packing_size);

		echo $alt_alt_packing_size[$key].'-'.$material->material_category_new_id.'-'.$material->brand;
	
	  }
	 public function company_get_material_excise($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	

		echo $material_vat->excise;
			
	  }
		
	 public function company_get_material_vat($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	

		echo $material_vat->vat;

	  }
		
	 public function get_warehousename_filter_delivery($id,$warehouse_url)
      {
				
		$material =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distributor', '=', $id)->where('warehouse_type', '=',1);
	
		?>
			<option value=""> </option>
			<?php
					foreach($material as $material_name)
						{
							?>
			<option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>">
				<?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>
			<?php		
			}
					//return response()->json($get_data);
		  
	   }
		
	  public function get_return_code_delevery($id)
	   {
			
		  $result = DB::table('tbl_company_delivery_header')
			->select('tbl_company_delivery_header.company_delivery_number')
			->where('tbl_company_delivery_header.order_type', '=', $id)
			->get()->first();
				
	      if($result=='')
			   
			{
			   if($id=='1')
				 {
				   $getcode = ManageCodeModel::where('id', 1)->first();
				   $last_code = $getcode->delivery_order_no;
				 }
               else{
					  $getcode = ManageCodeModel::where('id', 1)->first();
					  $last_code = $getcode->delivery_return_order_number;
					}						
			
		     } 
		   else{
		         $getcode = DB::table('tbl_company_delivery_header')
                            ->select('tbl_company_delivery_header.company_delivery_number')
			                ->where('tbl_company_delivery_header.order_type', '=', $id)->get()->last();
							
		          $last_code = ++$getcode->company_delivery_number;
		       }
		
                 echo $last_code;
			
	    }
	  public function deliver_export($id) 
    {
        return Excel::download(new SalesDeliveryExport($id), 'delivery.xlsx');
    }
	
	public function deliver_export_pdf($id)
	 {
		 
	   $user_id=Session::get('user_id');
		
       $get_data= DB::table('tbl_company_delivery_header')
		         ->leftjoin('tbl_customer','tbl_company_delivery_header.customer','=','tbl_customer.id')
				 ->leftJoin('tbl_user', 'tbl_company_delivery_header.created_user', '=', 'tbl_user.id')
		         ->leftjoin('tbl_warehouse','tbl_company_delivery_header.warehouse','=','tbl_warehouse.id')
		         ->leftjoin('tbl_company_order_header','tbl_company_delivery_header.order_number','=','tbl_company_order_header.id')
				  ->leftjoin('tbl_currency_type','tbl_company_delivery_header.currency','=','tbl_currency_type.id')
				  ->leftjoin('tbl_return_order_header','tbl_company_delivery_header.return_number','=','tbl_return_order_header.id')
				  ->leftjoin('tbl_company','tbl_company_delivery_header.company_id','=','tbl_company.id')
				 
		        ->select('tbl_company_delivery_header.company_delivery_number','tbl_customer.*','tbl_user.first_name','tbl_company_delivery_header.created_at as created_date',
				'tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no as com_tin_no',
				'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_company_order_header.company_order_number',
				'tbl_company_delivery_header.total_gross','tbl_company_delivery_header.total_Excise','tbl_company_delivery_header.total_vat',
				'tbl_company_delivery_header.net_total_amount','tbl_company_delivery_header.total_discount', 'tbl_company_delivery_header.total_delivery_value','tbl_company_delivery_header.order_type', 'tbl_company_delivery_header.created_at',
				'tbl_company_delivery_header.delivery_date','tbl_currency_type.currency_notation', 'tbl_return_order_header.return_order_number','tbl_company.company_logo'
				)
				  ->where('tbl_company_delivery_header.id','=',$id)
				 ->get()->first();
				 
				 

			 
			$get_data_details =DB::table('tbl_company_delivery_detail')
  
			   ->leftJoin('tbl_material_master', 'tbl_company_delivery_detail.material_id', '=', 'tbl_material_master.id')
			   ->leftJoin('tbl_unit_of_measurement', 'tbl_company_delivery_detail.uom', '=', 'tbl_unit_of_measurement.id')
			   ->leftJoin('tbl_reason','tbl_company_delivery_detail.return_type','=','tbl_reason.id')
			   ->leftJoin('tbl_reason_type','tbl_company_delivery_detail.resion','=','tbl_reason_type.id')
			   
	  
			  ->select('tbl_company_delivery_detail.quantity','tbl_company_delivery_detail.unite_price','tbl_company_delivery_detail.gross_total','tbl_company_delivery_detail.vat','tbl_company_delivery_detail.excise','tbl_company_delivery_detail.discount','tbl_company_delivery_detail.net_amount','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type','tbl_reason_type.return_type','tbl_reason.reason_type')
			  ->where('tbl_company_delivery_detail.header_id','=',$id)
			  ->get()->all();
		
           $pdf=PDF::loadView('export.pdf.comapny_delivery_pdf',compact('get_data','get_data_details'));
		  
		  return $pdf->download('company_delivery.pdf');
	
        
	    //return response()->json($get_data);
	 }


	 public function order_distributer_base_customer_delivery($id)
	 {
		$customer_type =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);
		 
		 $cust_id=array();
		foreach($customer_type as $customer_type){
			
			    $cust_id[]=$customer_type->id;
		     }
		 $customer =CustomerModel::all()->sortByDesc('ids')->where('customer_type', '=',2)->whereIn('route_id',$cust_id)->where('status', '=', 'active'); 
		  
		?>
		<option  value=""></option>
		<?php
		foreach($customer as $customer_name)
		  {
			?>
			  <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		   <?php		
		  }
		
		 //return response()->json($get_data);
		
	 }

	 public function get_all_distributer_customer_delivery($id)
	 {
		
		$customer_type =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active');
          
		?>
		<option  value="">     </option>
		<?php
		 foreach($customer_type as $customer_name)
		  {
			?>
			  <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		   <?php		
		  }
		
		 //return response()->json($get_data);
		
	 }
	 public function sales_order_get_customer_delivery($id)
	 {
		
		$customer_type =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',3)->where('route_id', '=',null)->where('status', '=', 'active');
        
		?>
		<option  value="">     </option>
		<?php
		foreach($customer_type as $customer_name)
		  {
			?>
			  <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		   <?php		
		  }
		
		 //return response()->json($get_data);
		
	 }

	 public function order_get_warehouse_delivery($id)
	 {
				 
	    $warehouse_name =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=', $id)->where('warehouse_type', '=', 1)->where('status', '=', 'active');

		?>
		<option  value="">     </option>
		<?php
	    foreach($warehouse_name as $warehouse)
		  {
			?>
			<option value="<?php echo $warehouse->id ?>"  ><?php echo $warehouse->warehouse_code.' - '.$warehouse->warehouse_name  ?></option>	
		 	<?php		
		  } 
		
		  //return response()->json($get_data);
		
	 }
public function cancle_status(Request $request)
{ 
	
	$hh=DB::table('tbl_company_delivery_header')
	->where('id', $request->delivery_id)
	->update([
		'approval_status' => '2',
		'Reason' => $request->delivery_name
	]); 
	return redirect(route('delivery_list'))->with('successMessage','Delivery Note Rejected Successfully');
}

 public function approved_status($id) 
  {
	    $company_details=Company_details(); 
		$current = Carbon::now();
		$user_id=Session::get('user_id'); 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			$final_array=array();
		DB::beginTransaction();
		try{
 
			   $header_id1 =DB::table('tbl_company_delivery_header')->where('id',$id)->first();
			   $details=DB::table('tbl_company_delivery_detail')->where('header_id',$header_id1->id)->get();

				DB::table('tbl_company_delivery_header')
				 ->where('id', $header_id1->id)
				 ->update(['approval_status' => '1']); 
				 $finance_total=0;
					if($header_id1->order_type=='1'){
					
						foreach ($details as $data_details) { 
							$stock = DB::table('tbl_warehouse_stock')
							->where('tbl_warehouse_stock.warehouse_id','=',$header_id1->warehouse)
							->where('tbl_warehouse_stock.material_id','=',$data_details->material_id)
							->get()->all(); 
						
						  $count=count($stock);
						//  dd($count);  
							if($count>0)
								{
								if($stock[0]->qty >= $data_details->base_qty)
								{ 
								// increamenting from 2nd warehouse
								$query = DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $header_id1->warehouse)
								->where('material_id','=',$data_details->material_id);
								$query->decrement('qty',$data_details->base_qty); 

								$moving_price = DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $header_id1->warehouse)
								->where('material_id','=',$data_details->material_id)->get()->first();
								   
								$current_inventory=($moving_price->inventory_value)-round($data_details->unite_price*$data_details->quantity,2);
									$current_moving_price=$moving_price->moving_average_price;
									//dd($moving_price);  
							   if($company_details->moving_average_price=='1'){
								   DB::table('tbl_warehouse_stock')
								   ->where('warehouse_id', $header_id1->warehouse)
								   ->where('material_id','=',$data_details->material_id)
								   ->update(
									   [
										   'moving_average_price' => $current_moving_price,
										   'inventory_value' => $current_inventory,
									   ]);
														
									$moving_average_prices=array(
										'source'                 => 'Order Delivery',
										'is_opening_stock'       => '0',
										'warehouse_id'           => $header_id1->warehouse,
										'item_id'                => $data_details->material_id,
										'qty'                    => $data_details->base_qty,
										'current_stock'          => $moving_price->qty,
										'operation'              => 'Decrement',
										'header_id'              =>  $header_id1->id,
										'standard_price'         => $data_details->unite_price,
										'last_moving_price'      => $moving_price->moving_average_price,
										'current_moving_price'   => $current_moving_price,
										'last_inventory_value'   => $moving_price->inventory_value,
										'current_inventory_value'=> $current_inventory,
										'date'                   => $current,
										'created_at'             => $current,
										);
		
										DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
									   }

								}
								else{
									DB::rollback();
								return redirect(route('delivery_list'))->with('alertMessage','Stock not available!');

								}
								 
								} else{
									DB::rollback();
								return redirect(route('delivery_list'))->with('alertMessage','Stock not available!');

								}

							if($company_details->moving_average_price=='1'){
										if($current_moving_price){
											$current_moving_price=$current_moving_price;
										}else{
											$current_moving_price=$data_details->unite_price;
										}
									}else{
										$current_moving_price=$data_details->unite_price;
									}
					
									$data6=array(
					
										'gl_id' 	=> '195',
										'credit'    => $current_moving_price* $data_details->quantity,
										'debit'     => 0,
										'mat_id'     => $data_details->material_id,
									); 
					
									$data7=array(
					
										'gl_id'    	=> '194',
										'debit'    	=> $current_moving_price* $data_details->quantity, 
										'credit'   	=> 0,
										'mat_id'     => $data_details->material_id,
									);  
									$finance_total= ($current_moving_price* $data_details->quantity)+$finance_total;
								  array_push($final_array ,$data7,$data6); 
								  
							}

					}else if($header_id1->order_type=='2'){ 
					
						foreach ($details as $data_details) {
							//dd($data_details);
							$stock = DB::table('tbl_warehouse_stock') 
							//->select('tbl_warehouse.material_id',  'tbl_warehouse.id')
							->where('tbl_warehouse_stock.warehouse_id','=',$header_id1->warehouse)
							->where('tbl_warehouse_stock.material_id','=',$data_details->material_id)
							->get()->all();  
							 
							$count=count($stock);
							 
							if($count>0)
								{ 
								// increamenting from 2nd warehouse 
								$query = DB::table('tbl_warehouse_stock')
								->where('warehouse_id',$header_id1->warehouse)  
								->where('material_id','=',$data_details->material_id); 
								$query->increment('qty',$data_details->base_qty); 
 
								$moving_price = DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $header_id1->warehouse)
								->where('material_id','=',$data_details->material_id)->get()->first();
								 // dd($moving_price,$header_id1->warehouse); 
								$current_inventory=($moving_price->inventory_value)+round($data_details->unite_price*$data_details->quantity,2);
									$current_moving_price=$moving_price->moving_average_price;
									  
							   if($company_details->moving_average_price=='1'){
								   DB::table('tbl_warehouse_stock')
								   ->where('warehouse_id', $header_id1->warehouse)
								   ->where('material_id','=',$data_details->material_id)
								   ->update(
									   [
										   'moving_average_price' => $current_moving_price,
										   'inventory_value' => $current_inventory,
									   ]);
														
									$moving_average_prices=array(
										'source'                 => 'Return Delivery',
										'is_opening_stock'       => '0',
										'warehouse_id'           => $header_id1->warehouse,
										'item_id'                => $data_details->material_id,
										'qty'                    => $data_details->base_qty,
										'current_stock'          => $moving_price->qty,
										'operation'              => 'Increment',
										'header_id'              =>  $header_id1->id,
										'standard_price'         => $data_details->unite_price,
										'last_moving_price'      => $moving_price->moving_average_price,
										'current_moving_price'   => $current_moving_price,
										'last_inventory_value'   => $moving_price->inventory_value,
										'current_inventory_value'=> $current_inventory,
										'date'                   => $current,
										'created_at'             => $current,
										);
		
										DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
									   } 
								 
								}else{
									$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($data_details->material_id);	

									$warehouse_details = DB::table('tbl_warehouse')
									->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
									->where('tbl_warehouse.id','=',$header_id1->warehouse)
									->get()->first(); 
									 
									$data4=array(
   
										'region'                => $warehouse_details->region,
										'subregion'             => $warehouse_details->sub_region,
										'warehouse_id'          => $header_id1->warehouse,
										'material_category_id'  => $material->material_category_id,
										'material_id'           => $data_details->material_id,
										'uom_id'                => $material->uom_id,
										'qty'                   => $data_details->base_qty,
										'material_type'         => $material->material_types_id,
										'created_at'            => $current,
									);
									 							 
									DB::table('tbl_warehouse_stock')->insert($data4);


								 $moving_price = DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $header_id1->warehouse)
								->where('material_id','=',$data_details->material_id)->get()->first();
								 	
								$current_inventory=($moving_price->inventory_value)+round($data_details->unite_price*$data_details->quantity,2);
									$current_moving_price=$moving_price->moving_average_price;
									 
							   if($company_details->moving_average_price=='1'){
								  
														
									$moving_average_prices=array(
										'source'                 => 'Order Return Delivery',
										'is_opening_stock'       => '0',
										'warehouse_id'           => $header_id1->warehouse,
										'item_id'                => $data_details->material_id,
										'qty'                    => $data_details->base_qty,
										'current_stock'          => $moving_price->qty,
										'operation'              => 'Increment',
										'header_id'              => $header_id1->id,
										'standard_price'         => $data_details->unite_price,
										'last_moving_price'      => $moving_price->moving_average_price,
										'current_moving_price'   => $current_moving_price,
										'last_inventory_value'   => $moving_price->inventory_value,
										'current_inventory_value'=> $current_inventory,
										'date'                   => $current,
										'created_at'             => $current,
										);
		
										DB::table('tbl_moving_average_price')->insert($moving_average_prices);	

										DB::table('tbl_warehouse_stock')
										->where('warehouse_id', $header_id1->warehouse)
										->where('material_id','=',$data_details->material_id)
										->update(
											[
												'moving_average_price' => $current_moving_price,
												'inventory_value' => $current_inventory,
											]);
									   } 
								}

								if($company_details->moving_average_price=='1'){
									if($current_moving_price){
										$current_moving_price=$current_moving_price;
									}else{
										$current_moving_price=$data_details->unite_price;
									}
								}else{
									$current_moving_price=$data_details->unite_price;
								}
				
								$data6=array(
				
									'gl_id' 	=> '194',
									'credit'    => $current_moving_price* $data_details->quantity,
									'debit'     => 0,
									'mat_id'     => $data_details->material_id,
								); 
				
								$data7=array(
				
									'gl_id'    	=> '195',
									'debit'    	=> $current_moving_price* $data_details->quantity, 
									'credit'   	=> 0,
									'mat_id'     => $data_details->material_id,
								);  
								$finance_total= ($current_moving_price* $data_details->quantity)+$finance_total;
							  array_push($final_array ,$data7,$data6);
							}
								} 
 

				// foreach ($details as $data_details) {
				// 	// stock operation
				// 	$stock = DB::table('tbl_warehouse_stock')
				// 		->where('tbl_warehouse_stock.warehouse_id', '=', $header_id1->warehouse)
				// 		->where('tbl_warehouse_stock.material_id', '=', $data_details->material_id)
				// 		->first();  // Use first() to get a single result
				// dd($stock,$header_id1->warehouse,$header_id1);
				// 	if ($stock) { 
				// 		if ($stock->qty >= $data_details->base_qty) { 
				// 			// incrementing from 2nd warehouse
				// 			$query = DB::table('tbl_warehouse_stock')
				// 				->where('warehouse_id', $header_id1->warehouse)
				// 				->where('material_id', $data_details->material_id);
				
				// 			$query->decrement('qty', $data_details->base_qty);
				// 		} else {
				// 			DB::rollback();
				// 			return redirect(route('delivery_list'))->with('alertMessage', 'Stock not available!');
				// 		}
				// 	} else {
				// 		DB::rollback();
				// 		return redirect(route('delivery_list'))->with('alertMessage', 'Stock not available!');
				// 	}
				// }
				
				$current_now=Carbon::now();
				$financial_year = financial_year();
				 
				$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
			   
               if($financial_dates){
				//finance data store in explode  Company_wise_menu()
				$finace = explode(',', $login_user->menu_id);  
				 
				//finance junral entry data store 
				if(in_array("22", $finace))
				 { 

					$gl_master = DB::table('tbl_gl_master')
					->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
					->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
					->where('customer_gl','=', $header_id1->customer)
					->first();
					//gl master customer id get in data insert 
					if($gl_master!='')
					 {  

						$result = DB::table('tbl_journal_entry_header')
						   ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 

						if($result=='')
						 {

							$getcode = ManageCodeModel::where('id', 1)->first();
							$last_codess = $getcode->journal_code;

						 }
						else
						 {

							$getcode = $result->journal_code; 
							$last_codess = ++$getcode;
						 }
							
							$j_e_date=date("Y-m-d");  
							$date=date_create($j_e_date);
                       
						if($header_id1->order_type=='1')
						 { 
							$total_debit = 0;
							$total_credit = 0;
				 
							//finance tbl j entery insert   
							$data6=array(
								'journal_code'       	=>  $last_codess,
								'journal_date'       	=>  $j_e_date,
								'remark'				=>	$header_id1->remark,
								'currency'           	=>  $login_user->currency_id,
								'company_id'         	=>  $login_user->company_id, 
								'total_dr'       		=>  $finance_total, 
								'total_cr'          	=>  $finance_total,
								//'warehouse_id'          	=>  $header_id1->warehouse, 
								'created_at'         	=> 	$current,
								'entered_by'         	=> 	$user_id,
								'approved_by'     	    =>  $user_id, 
								'approved_date'			=>  $j_e_date,
								'status'		        =>	'approved', 
								'transaction_code'      => 	$header_id1->company_delivery_number,
								'transaction_id'	    =>	$id,
								'transaction_source'    =>  'Order Delivery',
								'created_user'          =>  $user_id,

							);
							$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
							 
							//updated in credit tbl 
							DB::table('tbl_company_delivery_header')
								->where('id',$id)  
								->update(['jv_id' 		=> $header,
								'journal_entry_code'    =>  $last_codess,
								'journal_entry_date'    =>   $j_e_date]); 

								foreach($final_array as $k => $final){

									$data7=array( 
										'header_id'   	 	=>  $header, 
										'gl_id'		 	 	=> 	$final['gl_id'] ,
										'debit' 		 	=>  $final['debit'] ,
										'credit' 		 	=>  $final['credit'] , 
										//'warehouse_id'      =>  $header_id1->warehouse, 
										'created_at'      	=> $current,
										'cost_center_id'  	=> 	null,
										'is_approve' 		=> '1',
										'post_reference'  	=> $header_id1->company_delivery_number .'/'. $j_e_date .'/'. 'Order Delivery',
									);
				
									$total_debit	+=  $final['debit'];
									$total_credit	+=  $final['credit'];
				
									DB::table('tbl_journal_entry_details')->insert($data7);
								}
							// if($header_id1->total_gross>0){

							// 	$data7=array(
							// 		'header_id'    		=>  $header, 
							// 		'gl_id'		 		=>  194,
							// 		'debit' 		 	=>  $header_id1->total_gross ,
							// 		'created_at'     	=>  $current, 
							// 		'cost_center_id' 	=>  null,
							// 		'is_approve'  	    => 	'1',
							// 		'post_reference' 	=>  $header_id1->company_delivery_number .'/'. $j_e_date .'/'. 'Order Delivery',
							// 	); 

							// 	DB::table('tbl_journal_entry_details')->insert($data7);

							// 	$total_debit += $header_id1->total_gross;

							// }

							// if($total_amount>0){

							// 	$data8=array(
							// 	'header_id'    		=>  $header, 
							// 	'gl_id'		 		=>  195,
							// 	'credit'         	=>  $total_amount, 
							// 	'debit' 		 	=>  null,
							// 	'created_at'     	=>  $current, 
							//     'cost_center_id' 	=>  null,
							// 	'is_approve'  	    => 	'1',
							// 	'post_reference' 	=>  $header_id1->company_delivery_number .'/'. $j_e_date .'/'. 'Order Delivery',
							// 	); 
							// 	DB::table('tbl_journal_entry_details')->insert($data8);

							// 	$total_credit += $total_amount;
 
							// }
						 
						}
						else if($header_id1->order_type=='2')
						 {
 
							$total_amounts = 0;
							$total_amounts = $header_id1->net_total_amount + ($header_id1->total_Excise) + ($header_id1->total_vat) ;
							$total_debit = 0;
							$total_credit = 0;
						 
							//finance tbl j entery insert   
							$data98=array(
								'journal_code'       	=>  $last_codess,
								'journal_date'       	=>  $j_e_date,
								'remark'				=>	$header_id1->remark,
								'currency'           	=>  $login_user->currency_id,
								'company_id'         	=>  $login_user->company_id, 
								'total_dr'       		=>  $finance_total, 
								'total_cr'          	=>  $finance_total,
								'created_at'         	=> 	$current,
								//'warehouse_id'          =>  $header_id1->warehouse, 
								'entered_by'         	=> 	$user_id,
								'approved_by'     	    =>  $user_id, 
								'approved_date'			=>  $j_e_date,
								'status'		        =>	'approved', 
								'transaction_code'      => 	$header_id1->company_delivery_number,
								'transaction_id'	    =>	$id,
								'transaction_source'    =>  'Order Return Delivery',
								'created_user'          =>  $user_id,

							);
							 
							$header =DB::table('tbl_journal_entry_header')->insertGetId($data98);   
							 
							//updated in credit tbl 
							DB::table('tbl_company_delivery_header')
								->where('id',$id)  
								->update(['jv_id' 		=>  $header,
								'journal_entry_code'    =>  $last_codess,
								'journal_entry_date'    =>  $j_e_date]); 

								foreach($final_array as $k => $final){

									$data7=array( 
										'header_id'   	 	=>  $header, 
										'gl_id'		 	 	=> 	$final['gl_id'] ,
										'debit' 		 	=>  $final['debit'] ,
										'credit' 		 	=>  $final['credit'] ,
										//'warehouse_id'      =>  $header_id1->warehouse, 
										'created_at'      	=> $current,
										'cost_center_id'  	=> 	null,
										'is_approve' 		=> '1',
										'post_reference'  	=> $header_id1->company_delivery_number .'/'. $j_e_date .'/'. 'Order Return Delivery',
									);
				
									$total_debit	+=  $final['debit'];
									$total_credit	+=  $final['credit'];
				
									DB::table('tbl_journal_entry_details')->insert($data7);
								}
							// if($header_id1->total_gross>0){

							// 	$data99=array(
							// 	'header_id'    		=>  $header, 
							// 	'gl_id'		 		=>  194,
							// 	'credit' 		 	=>  $header_id1->total_gross ,
							// 	'created_at'     	=>  $current, 
							//     'cost_center_id' 	=>  null,
							//     'is_approve'  	    => 	'1',
							// 	'post_reference' 	=>  $header_id1->company_delivery_number .'/'. $j_e_date .'/'. 'Return Delivery',
							// 	); 
							 
							// 	DB::table('tbl_journal_entry_details')->insert($data99);

							// 	$total_debit += $header_id1->total_gross;

							// }

							// if($total_amounts>0){

							// 	$data97=array(
							// 		'header_id'    		=>  $header, 
							// 		'gl_id'		 		=>  195,
							// 		'debit'         	=>  $total_amounts, 
							// 		'created_at'     	=>  $current, 
							// 		'cost_center_id' 	=>  null,
							// 		'is_approve'  	    => 	'1',
							// 		'post_reference' 	=>  $header_id1->company_delivery_number .'/'. $j_e_date .'/'. 'Return Delivery',
							// 	); 
								 
							// 	DB::table('tbl_journal_entry_details')->insert($data97);

							// 	$total_credit += $total_amounts;
 
							// }
							  
						}
						else{
							DB::rollback();
							return redirect(route('delivery_list'))->with('alertMessage','No record found3!');
		
						}
                           
						if($total_debit != $total_credit)
							{
							DB::rollback();
							return redirect(route('delivery_list'))->with('alertMessage','Delivery not save because Debit and Credit value is not same!');
	
	
							}
						else
							{
							DB::commit();
							return redirect(route('delivery_list'))->with('successMessage',$header_id1->company_delivery_number.' '.'Delivery Note Approved Successfully');
	
							}
						 
						 

					}else{
						DB::commit();
						return redirect(route('delivery_list'))->with('successMessage',$header_id1->company_delivery_number.' '.'Delivery Note Approved Successfully');

					}


				}
				else
				{
					DB::commit();
					return redirect(route('delivery_list'))->with('successMessage',$header_id1->company_delivery_number.' '.'Delivery Note Approved Successfully');

				}
			}
			else
			{
				DB::rollback();
				return redirect(route('delivery_list'))->with('alertMessage', "The current date is NOT within the financial year" ); 
	
			}  
          }
		catch (\Exception $exception)
		 {
		 
			DB::rollback(); 
			if ($exception->getCode() == 23000)
				 {
					return redirect(route('delivery_list'))->with('alertMessage', "Please Reload The Page And Try Again" ); 
				 }
				else
				 {
					return redirect(route('delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);

				 }

		}catch (\Throwable $exception) {
			 
			DB::rollback();
			return redirect(route('delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again."); 
		}
 
	 } 

	
 }