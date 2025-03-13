<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Models\MenuModel;
use App\Models\SubMenuModel;
use App\Exports\SalesOrderExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use Yajra\Datatables\Datatables;
use App\Models\ReasonTypeModel;  
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;

class SalesOrderController extends Controller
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
			$customer_type =CustomerTypeModel::whereIn('id',[2])->where('status', '=', 'active')->get()->all();
		 

		    return view('Company_Transaction.sales_order_list',compact('warehouse','customer_type'));
    }
	
	public function sales_order_list_ajax(Request $request)
    {
		$role = login_role_info();
		  
	if($request->ajax()) {
	 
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
		  
		   if($request->customer_type!='')
		  {
			$where .= "AND riheader.customer_type = '".$request->customer_type."'";
		  }
		  
		  if($request->distribution_type!='')
		  {
			$where .= "AND riheader.distribution_type_id = '".$request->distribution_type."'";
		  }
				  
		if($request->customer!='')
		  {
			$where .= "AND customer.id = '".$request->customer."'";
		  }
					
		if($request->warehouse!='')
		  {
			$where .= "AND warehouse.id = '".$request->warehouse."'";
		  }

		  if($role->is_route_access==1)
			{
				 
				$where .= "AND riheader.warehouse_id in(".$role->warehouse_id.")";
			}
		 
		$get_data = DB::select("SELECT riheader.*, 
			customer.customer_code,customer.customer_name,
			warehouse.warehouse_code,warehouse.warehouse_name, 
			currency.currency_notation ,customer_typ.customer_type_name
			FROM tbl_company_order_header as riheader 
			LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id 
			LEFT JOIN tbl_customer_type as customer_typ on riheader.customer_type=customer_typ.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
			WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC "); 
                 
			$array_data=array();
			foreach($get_data as $key=>$row){

				$approval_status='';
					 
					 if($row->approval_status==0)
					 {
						 $approval_status='Pending'; 
					 }
					 else if($row->approval_status==1)
					 {
						 $approval_status='Approved';
					 }
					 else if($row->approval_status==2)
					 {
						 $approval_status='Rejected';
					 }

					 $is_deliver='';
					 
					 if($row->is_deliver==0)
					 {
						 $is_deliver='Not Delivered'; 
					 }
					 else if($row->is_deliver==1)
					 {
						 $is_deliver='Delivered';
					 }
					 

				$array_data[$key]['company_order_number']      	= $row->company_order_number;
				$array_data[$key]['customer_type']    			= ($row->customer_type_name);
				$array_data[$key]['company_order_date']    		= date("d M Y g:i A", strtotime($row->company_order_date));
				$array_data[$key]['customer']  					= ucfirst($row->customer_name);
				$array_data[$key]['warehouse']  				= ucfirst($row->warehouse_name);
				$array_data[$key]['order_total'] 	 			= $row->currency_notation .' '.number_format($row->total_order_value);
				$array_data[$key]['id']         				= $row->id;
				$array_data[$key]['approval_status']         			= $approval_status;
				$array_data[$key]['is_deliver']         			= $is_deliver;
			} 


			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
			<i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
			 
			  <a class="dropdown-item" href="sales_order_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> 
			   <a class="dropdown-item" href="salesorderexport/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Export</i> </a> 
			    <a class="dropdown-item" href="salesorderexport_pdf/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Pdf</i> </a>';
				if($array_data['approval_status']=='Pending'){
					$edit_button .='<a class="dropdown-item" href="sales_order_edit/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
				  }
				  $edit_button .=' </ul>  </div>';

			return $edit_button;
			 
			})
			->rawColumns(['action'])
			->make(true);

			}	
 
		 
		 
    }
	  
   public function add()
	{  
		$role=login_role_info();
	    $user_id=Session::get('user_id');	  
		$result = DB::table('tbl_company_order_header')
		->select('tbl_company_order_header.company_order_number','tbl_company_order_header.id')->get()->sortByDesc('id')->first();
		 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->company_order_code;
		  }
		else
		  {

			 $getcode = $result->company_order_number; 
			 $last_code = ++$getcode;
		  }
		
			 $customer_type =CustomerModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '!=', 1);
			
			 if($role->is_route_access==1)
			 {
				$distribution =CustomerModel::where('status', '=', 'active')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get();
				 
			 }
			 else{
				$distribution =CustomerModel::where('status', '=', 'active')->where('customer_type','=',2)->get();
				 
			 }

			 if($role->is_route_access==1)
				{
				    $distribution_type =CustomerTypeModel::where('id','!=', '1')->where('status', '=', 'active')->get()->all();
				}
				else{
					$distribution_type =CustomerTypeModel::Where('id','!=', '1')->where('status', '=', 'active')->get()->all();
				}

				if($role->is_route_access==1)
				{ 
					$warehouseIds = explode(',', $role->warehouse_id);
					$warehouse=WarehouseModel::whereIn('id', $warehouseIds)
					->where('status', 'active')
					->orderByDesc('id')
					->get();
					 
				}else{
					$warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1,4])->OrderByDesc('id')->get();
				} 
		        
			   $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3);
			 /*  $material = DB::table('tbl_material_master')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
				->where('material_types_id', '=',3)
				->get()->all();
			  dd($material); */
			
			  $route=RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
					  
			  $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

			 
			return view('Company_Transaction.sales_order',compact('last_code','customer_type','route','material','login_user','distribution_type','distribution','warehouse'));
	 }

	 public function get_seles_direct_customer_list($warehouse_id)        
	{
		$warehouse =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',$warehouse_id)->get(); 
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
	 
		
    public function edit($id)
	 { 
		$role=login_role_info();
		  $user_id=Session::get('user_id');
		  $order_data = DB::table('tbl_company_order_header')
			 ->leftJoin('tbl_customer_type', 'tbl_company_order_header.customer_type', '=', 'tbl_customer_type.id')
			 ->leftJoin('tbl_customer', 'tbl_company_order_header.customer_id', '=', 'tbl_customer.id') 
			 ->where('tbl_company_order_header.id','=',$id)
			 ->select('tbl_company_order_header.*','tbl_customer_type.customer_type_code', 'tbl_customer_type.customer_type_name','tbl_customer.customer_code','tbl_customer.customer_name as cust_name')
			 ->get()->first();	

			 if (!is_object($order_data)) {
				return redirect(route('sales_order_list'))->with('successMessage', "No Record Found");
				  } 
           $warehouse=DB::table('tbl_warehouse') 
		    ->where('tbl_warehouse.id','=',$order_data->warehouse_id)  
		    ->select('tbl_warehouse.id', 'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
		    ->get()->first();
			if($role->is_route_access==1)
				{ 
					$warehouseIds = explode(',', $role->warehouse_id);
					$warehouse_direct=WarehouseModel::whereIn('id', $warehouseIds)
					->where('status', 'active')
					->orderByDesc('id')
					->get();
					 
				}else{
					$warehouse_direct =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1,4])->OrderByDesc('id')->get();
				} 
		        
		   
           $distributer = DB::table('tbl_customer')
			  ->where('tbl_customer.id','=',$order_data->distribution_type_id)
			 ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code','tbl_customer.customer_name')
			 ->get()->first();
           $material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('status', '=', 'active');
           $login_user = DB::table('tbl_user')
						->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
						->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
						->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
						->where('tbl_user.id', '=', $user_id)
						->get()->first();		   
                   						
		   $get_data_details =DB::table('tbl_company_order_detail')	  
		     ->leftJoin('tbl_material_master', 'tbl_company_order_detail.material_id', '=', 'tbl_material_master.id')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_company_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
  
		    ->select('tbl_company_order_detail.*','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_master.vat as material_vat','tbl_material_master.material_category_new_id as material_category_id','tbl_material_master.brand as brand_id','tbl_material_master.excise as material_excise')->  where('tbl_company_order_detail.header_id', '=', $id)->get()->all();	
		    $reason =ReasonTypeModel::all()->sortByDesc('id');
		    $get_data =DB::table('tbl_company_order_header')		
		    ->select('tbl_company_order_header.*')->where('tbl_company_order_header.id', '=',$id)->first();
	
			return view('Company_Transaction.sales_order_edit',compact('order_data','warehouse','material','login_user','get_data_details','reason','get_data','distributer','warehouse_direct'));
    }
		
   public function save(Request $request)
	{
		 //dd($request);
     if($request->updated_id) 
	  {
		
		   $get_region_subregion = DB::table('tbl_customer')
				->select('tbl_customer.id', 'tbl_customer.region','tbl_customer.sub_region')
				->where('tbl_customer.id', '=', $request->customer_id)
				->get()->first();
		   
	
			$current = Carbon::now();
			$user_id=Session::get('user_id');			
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id','tbl_user.company_id')
				->where('tbl_user.id', '=', $user_id)
				->get()->first(); 
			
			 $date = str_replace('/', '-', $request->delevery_date);
			 $newDate = date("d-m-Y", strtotime($date)); 
			        $data3=array
				       (  
						
						'company_order_date'         =>  $request->company_order_date,
						 'total_gross'               =>  $request->gross_amount_totali,
						 'net_total_amount'          =>  $request->net_amount_totali,
						 'total_excise'              =>  $request->excise_amount_totali,
						 'total_vat'                 =>  $request->vat_amount_totali,
						 'total_discount'            =>  $request->discount_amount_totali,
						 'pricing_plan_id'           =>  $request->pricing_plan_applied,
						 'total_order_value'         =>  $request->invoice_amount_totali,
						 'updated_user'              =>  $user_id,
						 'company_id'                =>  $login_user->company_id,
						  );
				 
				 DB::table('tbl_company_order_header')->where('id',$request->updated_id)->update($data3);
			 
		      $detail= DB::table('tbl_company_order_detail')
					->where('header_id', $request->updated_id)
					->get()->first();
			  if($detail!='')   
				{
				      $detail= DB::table('tbl_company_order_detail')
					->where('header_id', $request->updated_id)
					->delete();   
					 
				 }
					 
			  if($request->order_type==2)  
				{
					
				   foreach($request['material_name1'] as $key => $n)
					 {
						if($request->quantity1[$key ]!='')
						  {
							 $data2=array
									   (
										 'material_id'      => $request->material_name1[$key ],
										 'header_id'        => $request->updated_id,
										 'uom_id'           => $request->uom1[$key ],
										 'unite_price'      => $request->price1[$key ],
										 'gross_total'      => $request->gross1[$key ],
										 'vat'              => 0,
										 'excise'           => 0,
										 'total'            => $request->total1[$key ],
										 'net_amount'       => 0,
										 'quantity'         => $request->quantity1[$key ],
										 'return_type_id'   => $request->return_type[$key ],
										 'resion_id'        => $request->resion[$key ],
										 'base_qty'         => $request->opacking_size[$key ],
										 'created_at'       => $current,
										 'created_user'     => $user_id,
									   );
									 //  dd($data2);
						      DB::table('tbl_company_order_detail')->insert($data2); 
						    } 
						 }
				
					 }				
				
				   if($request->order_type==1) 
					 {
						foreach($request['material_name'] as $key => $n)
						  {
							 if($request->quantity[$key ]!='')
							   {
								  $data2=array(
										 'material_id'      => $request->material_name[$key ],
										 'header_id'        => $request->updated_id,
										 'uom_id'           => $request->uom[$key ],
										 'unite_price'      => $request->price[$key ],
										 'gross_total'      => $request->gross[$key ],
										 'vat'              => $request->vat[$key ],
										 'excise'           => $request->excise[$key ],
										 'total'            => $request->total[$key ],
										 'net_amount'       => $request->net_amount[$key ],
										 'quantity'         => $request->quantity[$key ],
										 'discount'         => $request->discount[$key ],
								         'discount_id'      => $request->discount_id[$key ],
										 'return_type_id'   => 1,
										 'resion_id'        => 1,
										 'base_qty'         => $request->packing_size[$key ],
										 'created_at'       => $current,
										 );
										 
								  DB::table('tbl_company_order_detail')->insert($data2);  
								 } 
						    }  
                          					
					   }	
                     
                return redirect(route('sales_order_list'))->with('successMessage',$request->company_order_number.' '.'Sales Order Updated Successfully');					 
	 			   
		 }
       else
        {				
			DB::beginTransaction();
		   try{

			$get_region_subregion = DB::table('tbl_customer')
                ->select('tbl_customer.id', 'tbl_customer.region','tbl_customer.sub_region')
			    ->where('tbl_customer.id', '=', $request->customer_id)
		        ->get()->first();
			   
				$current = Carbon::now();
				$user_id=Session::get('user_id');			
				$login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id','tbl_user.company_id')
					->where('tbl_user.id', '=', $user_id)
					->get()->first();
		   
				 $warehouse_id=16;
				 $date = str_replace('/', '-', $request->delevery_date);
				 $newDate = date("d-m-Y", strtotime($date));
				 $salesman_id=2;
				 if($request->customer_type=='3'){
					$warehouse = $request->warehouses_hidden_store;
				 }else{
					$warehouse = $request->warehouse;
				 }

 
				 $data3=array
				       (  
					   
						 'company_order_number'      =>  $request->company_order_number,
						 'currency_id'               =>  $login_user->currency_id,
						 'region_id'                 =>  $get_region_subregion->region,
						 'subregion_id'              =>  $get_region_subregion->sub_region,
						 'company_order_date'        =>  $request->company_order_date, 
						 'distribution_type_id'      =>  $request->distributor,
						 'customer_type'             =>  $request->customer_type,
						 'delevary_date'             =>  $newDate,
						 'customer_id'               =>  $request->customer_id,
						 'remark'                    =>  $request->comment, 
						 'warehouse_id'              =>  $warehouse,
						 'total_discount'            =>  $request->discount_amount_totali,
						 'order_type_id'             =>  $request->order_typehidden,
						 'total_gross'               =>  $request->gross_amount_totali,
						 'net_total_amount'          =>  $request->net_amount_totali,
						 'total_excise'              =>  $request->excise_amount_totali,
						 'total_vat'                 =>  $request->vat_amount_totali,
						 'pricing_plan_id'           =>  $request->pricing_plan_applied,
						 'tin_no'                    =>  $request->tin_no,
						 'total_order_value'         =>  $request->invoice_amount_totali,
						 'footer_total'              =>  $request->invoice_amount_totali, 
						 'created_at'                =>  $current,
						 'created_user'              =>  $user_id,
				         'vat_flag'                  =>  $request->vat_flag_store, 
				         'company_id'                =>  $login_user->company_id,
			            ); 
				
				$header_id =DB::table('tbl_company_order_header')->insertGetId($data3);
		
				if($request->vat[0]!='')
				  {
					 foreach($request['material_name'] as $key => $n)
				       {
						 if($request->quantity[$key ]!='')
						   {
							  $data2=array(
											 'material_id'      => $request->material_name[$key ],
											 'header_id'        => $header_id,
											 'uom_id'           => $request->uom[$key ],
											 'unite_price'      => $request->price[$key ],
											 'gross_total'      => $request->gross[$key ],
											 'vat'              => $request->vat[$key ],
											 'excise'           => $request->excise[$key ],
											 'total'            => $request->total[$key ],
											 'net_amount'       => $request->net_amount[$key ],
											 'quantity'         => $request->quantity[$key ],
											 'return_type_id'   => 1,
											 'resion_id'        => 1,
											 'discount'        => $request->discount[$key ],
								             'discount_id'     => $request->discount_id[$key ],
											 'base_qty'         => $request->packing_size[$key ],
											 'created_at'       => $current,
								          );
							   DB::table('tbl_company_order_detail')->insert($data2);
						    } 
					     }  
					 }	      
				    
				   DB::commit();
				   return redirect(route('sales_order_list'))->with('successMessage',$request->company_order_number.' '.'Sales Order Saved Successfully');         
						
			}

			catch (\Exception $exception)
			 {
				  
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('sales_order_list'))->with('alertMessage',"Please Reload The Page And Try Again"); 
				 }
				else
				 {
					 
					return redirect(route('sales_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('sales_order_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());

			 }
		 }
	 }
	
    public function get_material_detailsUom1($id,$row)
	 {
			$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
			t1.alt_uom) WHERE t1.`id`='.$id.'');
			
			$get_material_price=MaterialMasterModel::find($id);
			$alt_unit_price = explode(",",$get_material_price->alt_unit_price);
			
			//dd($alt_unit_price);
			//dd($material_master);
			$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
	
			foreach($material_master as $key=>$data)
			  {
	
				 ?>
					<option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
			     <?php
	 
			  }
     }
	   
    public function get_material_price($id,$val,$pricing_for,$based_on)
	 {
        
	     $p=0;
		$now = date('Y-m-d');
         if($pricing_for==4){

			$get_data_details =DB::table('tbl_pricing_plan as dheader')
				->leftJoin('tbl_new_price as details', 'dheader.id', '=', 'details.header_id')
				->select('details.*','dheader.id as pricing_id')
                ->where('dheader.price_applied_on','=',$pricing_for)
				->where('details.material_id','=',$val)
				->where('details.uom_id','=',$id) 
				->whereDate('dheader.valid_from', '<=', $now ) 
				->whereDate('dheader.valid_to', '>=', $now ) 
				->whereRaw('FIND_IN_SET("'.$based_on.'",dheader.key_account)')  
			
				->where('dheader.status','=','active') 
				->orderBy('dheader.id', 'DESC')
				->get()
				->all();
			
				if(count($get_data_details)>0){
				   return $get_data_details[0]->new_price.'-'.$get_data_details[0]->pricing_id;
				}
		 }else{

            $customer =CustomerModel::get()->sortByDesc('id')->where('id', '=', $based_on)->first();
            /*  dd($customer);  */
            $get_data_details =DB::table('tbl_pricing_plan as dheader')
			 ->leftJoin('tbl_new_price as details', 'dheader.id', '=', 'details.header_id')
			 ->select('details.*','dheader.id as pricing_id')
			  ->where('dheader.price_applied_on','=',$pricing_for) 
			 ->where('details.material_id','=',$val)
			 ->where('details.uom_id','=',$id) 
		      ->whereDate('dheader.valid_from', '<=', $now ) 
			 ->whereDate('dheader.valid_to', '>=', $now )   
		 	 ->whereRaw('FIND_IN_SET("'.$customer->route_id.'",dheader.route_id)')  

			->where('dheader.status','=','active') 
			->orderBy('dheader.id', 'DESC')
			->get()
			->all();
			
			if(count($get_data_details)>0){
			  return $get_data_details[0]->new_price.'-'.$get_data_details[0]->pricing_id;
			}
		 }
			

        if(count($get_data_details)<=0){

			$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
            $alt_uom = explode(",",$material->alt_uom);
		    $key = array_search($id, $alt_uom);
			$alt_unit_price = explode(",",$material->alt_unit_price);
	        return $alt_unit_price[$key].'-'.$p;

		}

	 }
	
	public function get_warehousename_filter($id,$warehouse_url)
     {
		$material =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distributor', '=', $id)->where('warehouse_type', '=', 1);
		
		?>
		<option  value="">     </option>
		<?php
	    foreach($material as $material_name)
		  {
			?>
			<option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>	
			<?php		
		  }
				
		 //return response()->json($get_data);
		
	 }
		
	public function get_material()
     {
	    // $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3);
		$material = MaterialMasterModel::where('unit_price', '>', 0)
		->where('status', '=', 'active')
		->where('material_types_id', '=', 3)
		->orderBy('material_name', 'asc') // Replace 'asc' with 'desc' for descending order
		->get();
		?>
		<option  value="">     </option>
		<?php
		foreach($material as $material_name)
	      {
			?>
			<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
			<?php		
		  }
				
		 //return response()->json($get_data);
		
	 }
  
    public function get_all_distributer_customer($id)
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
	 public function sales_order_get_customer($id)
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
	public function order_distributer_base_customer($id)
	 {
		
		$customer_type =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);	  
		 $cust_id=array();
		 
		foreach($customer_type as $customer_type){
			
			    $cust_id[]=$customer_type->id;
		     }
		 $customer =CustomerModel::all()->sortByDesc('ids')->where('customer_type', '=',2)->whereIn('route_id',$cust_id)->where('status', '=', 'active'); 
		 
		?>
		<option  value="">     </option>
		<?php
		foreach($customer as $customer_name)
		  {
			?>
			  <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		   <?php		
		  }
		
		 //return response()->json($get_data);
		
	 }
	
    public function order_manufacturer_warehouse($id)
	 {
				 
	    $warehouse_name =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=','0')->where('warehouse_type', '=','0')->where('status', '=', 'active');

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
    public function order_get_warehouse($id)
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
	
	public function order_get_customer_tin($id)
	 {
		$customer_tin =CustomerModel::get()->sortByDesc('id')->where('id', '=', $id)->where('status', '=', 'active')->first();
        echo $customer_tin->tin_no;
		
	 } 

    public function get_resion($id)
     {
		 
	    $reason =ReasonTypeModel::all()->sortByDesc('id')->where('return_type', '=', $id);
	 
	    foreach($reason as $key=>$data)
	      {
				
			?>
		    <option   value ="<?php echo $data->id; ?>" ><?php echo $data->reasion_type; ?></option>
		    <?php
	 
		  }
	   
	 } 		
	  
	public function view($id)
	 {   
	
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_company_order_header')

		->leftJoin('tbl_customer', 'tbl_company_order_header.customer_id', '=', 'tbl_customer.id')
		->leftJoin('tbl_warehouse', 'tbl_company_order_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_customer_type', 'tbl_company_order_header.customer_type', '=', 'tbl_customer_type.id')
		//->join('tbl_warehouse', 'tbl_company_order_header.warehouse', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_currency_type', 'tbl_company_order_header.currency_id', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_user', 'tbl_company_order_header.approved_by', '=', 'tbl_user.id')
		->leftJoin('tbl_user as u', 'tbl_company_order_header.cancel_by', '=', 'u.id')
		->leftJoin('tbl_user as us', 'tbl_company_order_header.created_user', '=', 'us.id')

		->select('tbl_company_order_header.*','tbl_customer.customer_name','tbl_customer.customer_code',
		'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer_type.customer_type_name','tbl_customer_type.customer_type_code','tbl_currency_type.currency_notation','tbl_user.first_name','u.first_name as name','us.first_name as f_nam')->where('tbl_company_order_header.id', '=',$id)->get()->first();
		
		 if (!is_object($get_data)) {
			return redirect(route('sales_order_list'))->with('successMessage', "No Record Found");
			  } 
		  $distributer = DB::table('tbl_customer')
			  ->where('tbl_customer.id','=',$get_data->distribution_type_id)
			 ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code','tbl_customer.customer_name')
			 ->get()->first();
		//dd($get_data);
		$get_data_details =DB::table('tbl_company_order_detail')

	   ->leftJoin('tbl_material_master', 'tbl_company_order_detail.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_company_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
	   ->leftJoin('tbl_reason_type', 'tbl_company_order_detail.resion_id', '=', 'tbl_reason_type.id')

	   ->select('tbl_company_order_detail.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name', 'tbl_unit_of_measurement.unit_notation',)->where('tbl_company_order_detail.header_id', '=', $id)
	   ->orderBy('tbl_material_master.material_name', 'asc')
	   ->get()->all();
	  
		//dd($get_data_details); 

		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		->where('tbl_user.id', '=', $user_id)
	    ->get()->first();			  

		//dd($get_data);
		$reason =ReasonTypeModel::all()->sortByDesc('id');
		
		return view('Company_Transaction.sales_order_view',compact('get_data','get_data_details','login_user','reason','distributer'));
		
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
		
	 public function get_material_alt_packing_size($id,$val)
	  {

		$discount_item=0; 
		$now = date('Y-m-d');
		$get_data_details =DB::table('tbl_discount as dheader')
		->select('dheader.*')
	     ->whereDate('dheader.from_date', '<=', $now ) 
		 ->whereDate('dheader.to_date', '>=', $now ) 
		 ->whereRaw("find_in_set($val,dheader.material_id)")
	     ->where('dheader.status','=','active') 
         ->where('dheader.product_distribution','=','4') 
		 ->orderBy('dheader.id', 'DESC')
		 ->get();

		
       if(count($get_data_details)>0){
		$discount_item=1;

	   }
	 
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        
		$alt_uom = explode(",",$material->alt_uom);
	   
		$key = array_search($id, $alt_uom);
	   
		$alt_alt_packing_size = explode(",",$material->alt_packing_size);

		echo $alt_alt_packing_size[$key].'-'.$material->material_category_id.'-'.$material->brand.'-'.$material->uom_id.'-'.$discount_item;
	
	  }
		
	 public function get_return_code($id)
	  {
		$result = DB::table('tbl_company_order_header')
			->select('tbl_company_order_header.company_order_number')
			->where('tbl_company_order_header.order_type_id', '=', $id)
			->get()->first();
			 
	    if($result=='')
		  {
			if($id=='1')
			  {
				 $getcode = ManageCodeModel::where('id', 1)->first();
				 $last_code = $getcode->company_order_code;
			  }
            else{
				  $getcode = ManageCodeModel::where('id', 1)->first();
				  $last_code = $getcode->company_return_order_code;
				}
			 
		
		  }else{
		          $getcode = DB::table('tbl_company_order_header')
						->select('tbl_company_order_header.company_order_number')
						->where('tbl_company_order_header.order_type_id', '=', $id)->get()->last();
						
		          $last_code = ++$getcode->company_order_number;
		        }
		
         echo $last_code;
			
	   }
	   
	   
	   public function export($id) 
    {
        return Excel::download(new SalesOrderExport($id), 'sales_order.xlsx');
    }
	public function sale_order_pdf($id)
	 {
		  $user_id=Session::get('user_id');
		 $get_data = DB::table('tbl_company_order_header')
		         ->leftjoin('tbl_customer','tbl_company_order_header.customer_id','=','tbl_customer.id')
		         ->leftjoin('tbl_warehouse','tbl_company_order_header.warehouse_id','=','tbl_warehouse.id')
		         ->leftjoin('tbl_currency_type','tbl_company_order_header.currency_id','=','tbl_currency_type.id')
				 ->leftjoin('tbl_company','tbl_company_order_header.company_id','=','tbl_company.id')
				 ->leftjoin('tbl_user','tbl_company_order_header.created_user','=','tbl_user.id')
				 ->leftjoin('tbl_user as ap_user','tbl_company_order_header.approved_by','=','ap_user.id')
				 ->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')
				 ->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')

                  ->select( 
				  'tbl_company_order_header.*','tbl_company.company_name','tbl_company.address as com_address','tbl_company.contact_no','tbl_company.email_id','tbl_company.company_tin_no','tbl_user.first_name','ap_user.first_name as fname','tbl_company_order_header.approved_date',
				  'tbl_company_order_header.company_order_number','tbl_company_order_header.created_at','tbl_company_order_header.delevary_date','tbl_customer.address','tbl_customer.email',
				  'tbl_customer.customer_name',
				  'tbl_customer.customer_code',
				  'tbl_warehouse.warehouse_code','tbl_city.city_name','tbl_country.country_name',
				  'tbl_warehouse.warehouse_name',
				  'tbl_currency_type.currency_notation',
				  'tbl_company_order_header.total_gross',
				  'tbl_company_order_header.total_vat',
				  'tbl_company_order_header.net_total_amount',
				  'tbl_company_order_header.total_excise',
				  'tbl_company_order_header.total_discount',
				  'tbl_company_order_header.total_order_value',
				  'tbl_company_order_header.order_type_id',
				  'tbl_company_order_header.remark','tbl_company.company_logo'
				  )
				  ->where('tbl_company_order_header.id','=',$id)
				 ->get()->first();
				 
				  // dd($get_data);

			 
			$get_data_details =DB::table('tbl_company_order_detail')

	   ->leftJoin('tbl_material_master', 'tbl_company_order_detail.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_company_order_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
	   ->leftJoin('tbl_reason_type', 'tbl_company_order_detail.resion_id', '=', 'tbl_reason_type.id')

	   ->select('tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_company_order_detail.quantity','tbl_company_order_detail.unite_price','tbl_company_order_detail.gross_total','tbl_company_order_detail.vat','tbl_company_order_detail.net_amount','tbl_company_order_detail.total','tbl_reason_type.reasion_type','tbl_reason_type.return_type','tbl_company_order_detail.discount','tbl_company_order_detail.excise')
	    ->where('tbl_company_order_detail.header_id','=',$id)
	   ->get()
	   ->all();
		
		 $pdf=PDF::loadView('export.pdf.sales_order_pdf',compact('get_data','get_data_details'));
		  
		  return $pdf->download('sales_order.pdf');
        
	    //return response()->json($get_data);
	 }


	 public function company_get_discount($dmaterial_id,$dbrand_id,$dcategory_id,$discount_for,$quantity)
	  {
		   /* dd($dmaterial_id,$dbrand_id,$dcategory_id,$discount_for,$quantity);   */

		    $discount_id='';
		    $discount_type=0;
		    $lower_range=0;
		    $upper_range=0;
		    $discount_value=0.00;

			$now = date('Y-m-d');

			$get_data_details =DB::table('tbl_discount as dheader')
			->leftJoin('tbl_discount_priority as priority_seq', 'dheader.id', '=', 'priority_seq.discount_id')
			->select('dheader.*')
            ->where('dheader.cat_distribution','=',$discount_for)
			->whereDate('dheader.to_date', '>=', $now ) 
			->where('dheader.status','=','active') 
			->orderBy('priority_seq.priority')
			->get()
			->first();
			

			/* $get_data_details =DB::table('tbl_category_discount_details as details')
			->leftJoin('tbl_discount as dheader', 'details.header_id', '=', 'dheader.id')
			->select('details.*')

			->where('details.category_id','=',$dcategory_id)
			->where('details.lower_range','<=',$quantity)
			->where('details.upper_range','>=',$quantity)
			->where('dheader.discount_on','=',1)
			->where('dheader.cat_distribution','=',$discount_for)
			->whereDate('dheader.to_date', '>=', $now ) 
			->where('dheader.status','=','active') 
			->orderBy('dheader.id', 'DESC')
			->get()
			->all();

			 if(count($get_data_details)<=0)
			{
				$get_data_details =DB::table('tbl_brand_discount_details as details')
				->leftJoin('tbl_discount as dheader', 'details.header_id', '=', 'dheader.id')
				->select('details.*')
	  
				 ->where('details.brand_id','=',$dbrand_id)
				 ->where('details.lower_range','<=',$quantity)
				 ->where('details.upper_range','>=',$quantity)
				 ->where('dheader.discount_on','=',2)
				 ->where('dheader.brand_distribution','=',$discount_for)
				 ->whereDate('dheader.to_date', '>=', $now ) 
				 ->where('dheader.status','=','active') 
				 ->orderBy('dheader.id', 'DESC')
				 ->get()
				 ->all();

				if(count($get_data_details)<=0){

					$get_data_details =DB::table('tbl_material_discount_details as details')
					->leftJoin('tbl_discount as dheader', 'details.header_id', '=', 'dheader.id')
					->select('details.*')
		  
					 ->where('details.material_id','=',$dmaterial_id)
					 ->where('details.lower_range','<=',$quantity)
					 ->where('details.upper_range','>=',$quantity)
					 ->where('dheader.discount_on','=',3)
					 ->where('dheader.product_distribution','=',$discount_for)
					 ->whereDate('dheader.to_date', '>=', $now ) 
					 ->where('dheader.status','=','active') 
					 ->orderBy('dheader.id', 'DESC')
					 ->get()
					 ->all();
			 	}
				
			}  */

		if(count($get_data_details)>0)
		{
			$discount_id=$get_data_details[0]->header_id;
		    $discount_type=$get_data_details[0]->discount_type;
		    $lower_range=$get_data_details[0]->lower_range;
		    $upper_range=$get_data_details[0]->upper_range;
		    $discount_value=$get_data_details[0]->discount_value;

		}

	/* 	dd($discount_id,$discount_type,$discount_value); */

		echo  $discount_id.'-'.$discount_type.'-'.$discount_value;

	  }

 public function approval($id)
	  { 
		//dd($id);
	   // $current = Carbon::now();
	    $current = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');
	    $login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
	
			$get_data = DB::table('tbl_company_order_header')
			->where('tbl_company_order_header.id', '=', $id)
			->update([  'approval_status'         => '1',
						'approved_date'  => $current,
						'approved_by'    => $user_id 
					]); 
		 return redirect(route('sales_order_list'))->with('successMessage','Sales Order Approved Saved Successfully'); 
    	} 
			
	  
	 public function cancel_s_orders(Request $request)
		{ 
		   $current = Carbon::now()->format('Y-m-d H:i:s'); 
		   $user_id=Session::get('user_id');	
		   DB::table('tbl_company_order_header')
		   ->where('id', $request->route_id)
		   ->update([
					 'approval_status'       		 => '2',
				     'cancel_by'    		 => $user_id,
				     'cancel_date'  		 => $current,
					 'rejected_reason'       => $request->reason_name
				   ]);
			return redirect(route('sales_order_list'))->with('successMessage','Status 
			Rejected Successfully'); 
		} 
 }
