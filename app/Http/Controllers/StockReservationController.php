<?php

namespace App\Http\Controllers;
use App\Models\RouteModel;
use App\Models\StockReservationModels;
use App\Models\AssetDepartmentModel;
use App\Models\CostCenterModel;
use App\Models\SalesmanModel;
use App\Models\SalesmanLoadModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;	
use App\Models\TypeModel;	
use App\Models\CustomerModel;	
use App\Models\WarehouseModel;
use App\Exports\SalesManLoadListExport; 
use Yajra\Datatables\Datatables;
use PDF; 
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class StockReservationController extends Controller
 {
	 
   public function list(Request $request)
    {	
		$get_data = DB::table('tbl_stock_reservation_header')
	         ->select('tbl_stock_reservation_header.*')->get();
		 
		return view('Stock_Management.stock_reservation_list',compact('get_data'));
    }
	
   public function view($id)
	{ 
		$get_data =DB::table('tbl_stock_reservation_header')
			->leftJoin('tbl_asset_department', 'tbl_stock_reservation_header.department', '=', 'tbl_asset_department.id')
			->leftJoin('tbl_cost_center', 'tbl_stock_reservation_header.cost_center', '=', 'tbl_cost_center.id')
			->leftJoin('tbl_warehouse', 'tbl_stock_reservation_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_production_order_header', 'tbl_stock_reservation_header.production_id', '=', 'tbl_production_order_header.id')
			->leftJoin('tbl_material_master', 'tbl_production_order_header.product', '=', 'tbl_material_master.id')
			->leftJoin('tbl_user', 'tbl_stock_reservation_header.entered_by', '=', 'tbl_user.id')
			->select('tbl_stock_reservation_header.*','tbl_asset_department.department_code','tbl_asset_department.name','tbl_cost_center.cost_center_code','tbl_cost_center.cost_center_name','tbl_user.first_name','tbl_production_order_header.production_order','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_material_master.material_name','tbl_material_master.material_code')
			->where('tbl_stock_reservation_header.id', '=', $id)
			->first();
		 
		$get_data_details =DB::table('tbl_stock_reservation_details') 
			->leftJoin('tbl_material_master', 'tbl_stock_reservation_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_stock_reservation_details.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->select('tbl_stock_reservation_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')
			->where('tbl_stock_reservation_details.header_id', '=', $id)
			->get();	  
 
		if (!is_object($get_data))
		 {
				return redirect(route('stock_reservation_list'))->with('successMessage', "No Record Found");
		 }    
		return view('Stock_Management.stock_reservation_view',compact('get_data','get_data_details'));
	 
    }
   public function add()
	{ 
		$role=login_role_info();
	    $result = DB::table('tbl_stock_reservation_header')
	   ->select('tbl_stock_reservation_header.reservation_no','tbl_stock_reservation_header.id')->get()->sortByDesc('id')->first();
			 
	  if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->reservation_no;
			
		  }
		else
		  {
			 $getcode = $result->reservation_no; 
			 $last_code = ++$getcode; 
			  
		  }
		  if($role->is_route_access==1)
		  {	
		   $get_data=WarehouseModel::WhereIn('warehouse_type',[0,1,3,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		  }
		  else{
			  $get_data=WarehouseModel::WhereIn('warehouse_type',[0,1,3,4])->where('status','=','active')->orderbyDesc('id')->get();
			   
			  }
		  
		 $get_material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();
		 $departments =AssetDepartmentModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $cost_centers =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 //dd($route);
		    $user_id=Session::get('user_id'); 
	        $login_user = DB::table('tbl_user') 
		    ->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
		    ->where('tbl_user.id', '=', $user_id)
		    ->get()->first();      


		// For Material Type
		$material_type = TypeModel::all()->sortByDesc('id');  

		$role=login_role_info();
	
		if($role->is_route_access==1)
		{
			
		$distibutor =CustomerModel::all()->sortByDesc('id')->where('customer_type', 2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id));  
			
		}
		else{

		$distibutor =CustomerModel::all()->sortByDesc('id')->where('customer_type', 2)->where('status', '=', 'active')->all(); 

		}
			 
		
		 return view('Stock_Management.stock_reservation',compact('get_material','departments','cost_centers','user_id','login_user','last_code','material_type','distibutor','get_data'));
    }
	
    
   	public function save(Request $request)
	{
		DB::beginTransaction();
		try{

	  	$current = Carbon::now();
        $user_id=Session::get('user_id');	
		$login_user = DB::table('tbl_user')
			->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
	 
	  	$data3=array
	     (				 
			'distributor_id'            =>  $request->distributor,
			'warehouse_id'            	=>  $request->warehouse,
			'material_type_id'          =>  $request->material_type,
			'entered_by'            	=>  $user_id,
			'reservation_no'         	=>  $request->reservation_no,
			'reservation_date' 			=>  $request->reservation_date,
			'requested_by' 				=>  $request->requested_by,
			'reserve_for'      			=>  $request->reserve_for,
			'department'        		=>  $request->department,
			'production'      			=>  $request->production,
			'service_ticket_no'         =>  $request->service_ticket_no,
			'sampling'					=>  $request->sampling,
			'charity'					=>	$request->charity,
			'others'					=>	$request->others,
			'reference_field'			=>	$request->reference_field,
			'cost_center'				=>	$request->cost_center,
			'reservation_remark'		=>	$request->reservation_remark,
			'production_id'		        =>	$request->production_data_id,
			'created_at'       			=>  $current,
			'created_user'       	    =>  $user_id,
			'company_id'       		    =>  $login_user->company_id,
		);


	   	$header_id =DB::table('tbl_stock_reservation_header')->insertGetId($data3);		  
    
		if($request->reserve_for=='2')
		 {

			if(count($request->material_name)>0)
			{
				
				foreach($request['material'] as $key => $n)
				{
					$material=DB::table('tbl_material_master')
					->select('uom_id')->where('id','=',$request->material[$key ])->first();
				
					$data2=array
					(				 
					'header_id'     	=> $header_id,
					'material_id'   	=> $request->material[$key ],
					'uom_id'           	=> $request->uom_id[$key ],
					'available_qty'     => $request->avail_qty[$key ],
					'requested_qty'     => $request->quantity[$key ],
					'unit_price'        => $request->unit_price[$key ],
					'total_amount'      => $request->total_amount[$key ],
					'created_at'    	=> $current,
					);

					DB::table('tbl_stock_reservation_details')->insert($data2);
					
				} 
			}
		 }
		else
		 {
			if(count($request->material_name)>0)
			{
				
				foreach($request['material_name'] as $key => $n)
				{
					$material=DB::table('tbl_material_master')
					->select('uom_id')->where('id','=',$request->material_name[$key ])->first();
				
					$data2=array
					(				 
					'header_id'     	=> $header_id,
					'material_id'   	=> $request->material_name[$key ],
					'uom_id'           	=> $request->uom[$key ],
					'available_qty'     => $request->aquantity[$key ],
					'requested_qty'     => $request->quantity[$key ],
					'created_at'    	=> $current,
					);

					DB::table('tbl_stock_reservation_details')->insert($data2);
					
				} 
			}
		 } 
 
		   DB::commit();
		   return redirect(route('stock_reservation_list'))->with('successMessage','Stock Reservation Saved Successfully');
          
	   }

	   catch (\Exception $exception)
		{
		   
		   DB::rollback();

		   if ($exception->getCode() == 23000)
			{
			   return redirect(route('stock_reservation_list'))->with('alertMessage', 'Please Reload The Page And Try Again');

			}
		   else
			{
			   return redirect(route('stock_reservation_list'))->with('alertMessage', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
			}
		   
		}
	   catch (\Throwable $exception)
		{
			   
			DB::rollback();
			return redirect(route('stock_reservation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
		}

    }
	 
   	public function get_material_details_stock_re($id,$row)
    {

		$material_master = DB::table('tbl_material_master')
		->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
		
		->select('tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_code')
		->where('tbl_material_master.id','=',$id)
		->get()->all();

		echo $material_master[0]->unit_notation.'-'.$material_master[0]->uom_id;


    }

   	public function get_material_name($material_type_id)
    {		
		$explode = explode(',',$material_type_id);

		$material =MaterialMasterModel::orderBy('material_name')->whereIn('material_types_id',$explode)->where('unit_price', '>', 0)->where('status', '=', 'active')->get();
			
		?>
		<option  value="">     </option>
		<?php
		foreach($material as $material_name)
	    {
			?>
			<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
			<?php		
	    }		
	}


	
    
    
	
	/* public function check_availbl_stocks($warehouse,$id,$val)
	  {
		 // dd($warehouse,$id,$val);
	 
		 $get_data = DB::table('tbl_warehouse_stock')
			
			->select(DB::raw('sum(tbl_warehouse_stock.qty) as stock_total'))
			->where('warehouse_id','=',$warehouse)
			->where('material_id','=',$val)
			->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id')
			->get()->all();
	     $total=count($get_data);
	     if($total>0)
		   echo $get_data[0]->stock_total;
		 else
		   echo $total;
         	
	  } */
	  
    
	
	 public function stock_reservation_list_ajax(Request $request)
    {
		
		if ($request->ajax()) {


			$get_data = DB::select("SELECT riheader.* 
			FROM tbl_stock_reservation_header as riheader
			WHERE riheader.id IS NOT NULL ORDER BY id DESC ");
	
			$array_data=array();
			foreach($get_data as $key=>$row){
				$array_data[$key]['reservation_no']     = $row->reservation_no;
				$array_data[$key]['reservation_date']   = date("d-m-Y", strtotime($row->reservation_date));

				$array_data[$key]['reserve_for']    	= ($row->reserve_for== '1' ? 'Department':($row->reserve_for=='2' ? 'Production':($row->reserve_for== '3' ? 'Service Ticket Number':($row->reserve_for== '4' ? 'Sampling':($row->reserve_for== '5' ? 'Charity':($row->reserve_for== '6' ? 'Others': ''))))));

				$array_data[$key]['reference_field']  	= ucfirst($row->reserve_for== '1' ? $row->department:($row->reserve_for== '2' ? $row->production:($row->reserve_for== '3' ? $row->service_ticket_no: ($row->reserve_for== '4' ? $row->sampling:($row->reserve_for== '5' ? $row->charity:($row->reserve_for== '6' ? $row->others: ''))))));

				$array_data[$key]['requested_by'] 	 	= ucfirst($row->requested_by);
				$array_data[$key]['is_stock_res']       = ($row->is_stock_res== '1' ? 'Issued':($row->is_stock_res== '2' ? 'Approved' :($row->is_stock_res== '0' ? 'Pending': '')));
				$array_data[$key]['id']         		= $row->id;	
			} 


			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="stock_reservation_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>';
			

			return $edit_button;
			})
			->rawColumns(['action'])
			->make(true); 
		  
		} 
		
    }  

  public function approval_stock_revers($id)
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
  
		  $get_data = DB::table('tbl_stock_reservation_header')
		  ->where('tbl_stock_reservation_header.id', '=', $id)
		  ->update([  'is_stock_res'         => '2',
					  'approved_date'  => $current,
					  'approved_by'    => $user_id 
				  ]);  
  
	  return redirect(route('stock_reservation_list'))->with('successMessage','Approved Successfully');	  
	    } 
		  
	
   public function cancel_p_stock_revrs(Request $request)
	     {
  
		 $current = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');	
		DB::table('tbl_stock_reservation_header')
		 ->where('id', $request->route_id)
		 ->update([
				   'is_stock_res'       		 => '3',
				   'cancel_by'    		 => $user_id,
				   'cancel_date'  		 => $current,
				   'rejected_reason'       => $request->reason_name
				 ]);
		  return redirect(route('stock_reservation_list'))->with('successMessage','Status 
		  Rejected Successfully');		  
	     }



	// For getting material available quantity 

	public function get_material_available_qty($warehouse_id,$material_id,$row)
	{
	  
		// $alt_unit_price = DB::select('SELECT qty as stock FROM `tbl_warehouse_stock` as ws WHERE ws.warehouse_id='.$id.' AND  `material_id` ='.$val.'');
		
		$value = DB::table('tbl_warehouse_stock')->select('qty')->where('warehouse_id',$warehouse_id)->where('material_id',$material_id)->first();
		
		echo (is_object($value) ? $value->qty : 0);		

	}


	public function get_warehouse($distibutor)  
	{
		
		$distibutor_warehouse=WarehouseModel::get()->sortByDesc('id')->where('warehouse_type','=',1)->where('status', '=', 'active')->where('distributor','=',$distibutor);  
		
		?>
		<option  value=""> </option> 
		<?php
		
		foreach($distibutor_warehouse as $warehouse_name)
		{
		?>
		<option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
		<?php		
		}
		  
	}


	public function material_type($warehouse)   
	{
		
		$distibutor_warehouse=WarehouseModel::all()->sortByDesc('id')->where('warehouse_type','=',1)->where('status', '=', 'active')->where('distributor','=',$distibutor)->all();
		
		?>
		<option  value=""> </option>
		<?php
		
		foreach($distibutor_warehouse as $warehouse_name)
		{
		?>
		<option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
		<?php		
		}
		  
	}



	public function get_production_data()
	 {
              $production=DB::table('tbl_production_order_header')->select('tbl_production_order_header.*','tbl_bills_material_header.bom_name')
			           ->leftjoin('tbl_bills_material_header','tbl_production_order_header.bill_of_material','=','tbl_bills_material_header.id')
			           ->where('tbl_production_order_header.status','=','Pending')
			           ->get();
			    
			  ?>
                <option value=""></option>
			  <?php
			  foreach($production as $production_data)
			  {
				?>
                <option value="<?php echo $production_data->id ?>"><?php echo $production_data->production_order.'-'.$production_data->bom_name ?></option>
                    <?php
			  }
	 }

	 public function get_bills_of_material_data($id,$warehouse)
	  {
              
			  $production=DB::table('tbl_production_order_header')
			        ->leftjoin('tbl_production_order_material_details','tbl_production_order_header.id','=','tbl_production_order_material_details.header_id')
			        ->leftjoin('tbl_material_master','tbl_production_order_material_details.material_description','=','tbl_material_master.id')
			        ->leftjoin('tbl_unit_of_measurement','tbl_production_order_material_details.production_uom','=','tbl_unit_of_measurement.id')
			        ->select('tbl_production_order_material_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')
					->where('tbl_production_order_header.status','=','Pending')
					->where('tbl_production_order_header.id',$id)
			        ->get();
				 
 
					$html="<table class='table table-bordered' id='mytable' style='width:100%'>
					        <thead>
							 <tr>
							 <th style='width:5%;'>S.No.</th>
							 <th style='width:33%;'>Material discription</th>
							 <th style='width:7%;'>Unit</th>
							 <th style='width:17%;'>Unit Price</th>
							 <th style='width:15%;'>Available Quantity</th>
							 <th style='width:15%;'>Quantity</th>
							 <th></th>
							 </tr>
							</thead>
							<tbody>";

							foreach ($production as $key => $production_data)
							 {

								$get_data = DB::table('tbl_warehouse_stock')
			                        ->select(DB::raw('sum(tbl_warehouse_stock.qty) as stock_total'))
									->where('warehouse_id','=',$warehouse)
									->where('material_id','=',$production_data->material_description)
									->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id')
									->get()->all();
									$total=count($get_data);
									if($total>0){
										$total1=$get_data[0]->stock_total;
									}
								    else{
									    $total1=$total;
								     }
									 
									 if($production_data->production_quantity > $total1){
										$style='solid red';
									 }
									 else{
										$style='';
									 }
								$html .= "<tr id='row_" . $key . "' style='border:".$style."'>
									<td>
										<label >" . ($key + 1) . "</label>
									</td>
									<td>
										 
										<input value='" .($production_data->material_code . " - " . $production_data->material_name). "' id='get_material1_" . $key . "' type='text' name='material1[]' class='form-control get_material1' autocomplete='off' readonly>
										<input value='" . $production_data->material_description . "' id='get_material_" . $key . "' type='hidden' name='material[]' class='form-control get_material' autocomplete='off' readonly>
									</td>
									<td>
									    <label >" . $production_data->unit_notation . "</label>
									 
										<input value='" . $production_data->production_uom . "' id='uom_id_" . $key . "' type='hidden' name='uom_id[]' class='form-control uom_id' autocomplete='off' readonly>
									</td>
									<td>
										<input value='" . $production_data->unit_price . "' id='unit_price_" . $key . "' type='text' name='unit_price[]' class='form-control unit_price' autocomplete='off'>
									</td>
									<td>
										<input value='".$total1."' id='avail_qty_" . $key . "' type='text' name='avail_qty[]' class='form-control avail_qty' autocomplete='off' readonly>
									</td>
									<td>
										<input value='" . $production_data->production_quantity . "' id='quantity_" . $key . "' type='text' name='quantity[]' class='form-control quantity' autocomplete='off' readonly>
										<input value='" . $production_data->spare_amunt . "' id='total_amount_" . $key . "' type='hidden' name='total_amount[]' class='form-control total_amount' autocomplete='off' readonly>
									</td>
									<td>
									  <button type='button' class='btn btn-danger font-weight-bold delete_row'>
									    <i class='fa fa-trash' aria-hidden='true' ></i>
								     </button>
									</td>
								</tr>";
							}

					$html.="</tbody></table>";
                      
					$return['html']=$html;
					 echo json_encode($return);die;

	        }
	 
   }
