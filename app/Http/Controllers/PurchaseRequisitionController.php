<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetDepartmentModel;
use App\Models\SupplierModel;
use App\Models\SupplierTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\ProjectMaster;
use App\Models\CustomerModel;
use App\Models\WarehouseModel;
use App\Models\CostCenterModel;
use Yajra\Datatables\Datatables;
use App\Exports\PurchaseOrderReportExport;
use App\Exports\PurchaseOrderReportExportPdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\LoginDetailsModels;
use PDF;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class PurchaseRequisitionController extends Controller
{
    public function list(Request $request)
	 {
		 
		 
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
			 
		if($request->order_type!='')
		  {
			$where .= "AND riheader.order_type = '".$request->order_type."'";
			 
		  }
	  
		    $supplier_name =SupplierModel ::all()->sortByDesc('id')->where('status', '=', 'active');
			$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

		
			$get_data = DB::select("SELECT riheader.*,riheader.id as close_id,warehouse.warehouse_name,warehouse.warehouse_code,
			currency.currency_notation
			
			FROM tbl_purchase_requisition_header as riheader
		 
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
		 
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id
			WHERE riheader.id IS NOT NULL ".$where."ORDER BY ID DESC ");
		 
		  return view('Purchase_Transaction.purchase_requisition_list',compact('get_data','supplier_name','supliertype'));
	  }

	 
	  public function purchase_requisition_list_ajax(Request $request)
       {
		 
		if ($request->ajax()) {
			 
			$role = login_role_info();
			$current_date=date("Y-m-d");	
			 
               $get_data = DB::table('tbl_purchase_requisition_header as riheader')
			   ->leftJoin('tbl_warehouse as warehouse', 'riheader.warehouse_id', '=', 'warehouse.id')
			   ->leftJoin('tbl_asset_department as department', 'riheader.department', '=', 'department.id')			 
			   ->leftJoin('tbl_currency_type as currency', 'riheader.currency_id', '=', 'currency.id')
			    ->select('riheader.*','riheader.id','department.name','department.department_code','warehouse.warehouse_name',
				'warehouse.warehouse_code','currency.currency_notation') 
			    ->orderBy('id', 'DESC');

				if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdate') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
		    	}
				  
			   $get_filtered_data=$get_data->get()->all();
			   
			   $warehouse_stock=array();
			 	foreach($get_filtered_data as $key=>$get_filter){
					 
					if($get_filter->status=='Order'){
                       $status='Ordered';
                       $class='text-bold fw-bolder';
					}
					if($get_filter->status=='Pending'){
						$status=$get_filter->status;
						$class='text-warning fw-bolder';
					}
					if($get_filter->status=='Rejected'){
						$status=$get_filter->status;
						$class='text-danger fw-bolder';
					}
					if($get_filter->status=='Approved'){
						$status=$get_filter->status;
						$class ='text-success fw-bolder';
					}
                 $warehouse_stock[$key]['purchase_requisition_number']  = $get_filter->purchase_requisition_number;
				 $warehouse_stock[$key]['requisition_date']             = date('d-m-Y',strtotime($get_filter->requisition_date));
				 $warehouse_stock[$key]['required_date']                = date('d-m-Y',strtotime($get_filter->required_date));
				 $warehouse_stock[$key]['department']                   = $get_filter->name;
                 $warehouse_stock[$key]['warehouse_name']               = $get_filter->warehouse_name;
                 $warehouse_stock[$key]['status']                       = $status;
                 $warehouse_stock[$key]['class_name']                   = $class;
                 $warehouse_stock[$key]['id']                           = $get_filter->id ; 
				}
			 
			  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="purchase_requisition_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
				  if($warehouse_stock['status']=='Pending')
		           {
			
			        $edit_button .= '<a class="dropdown-item" href="purchase_requisition_edit/' .$warehouse_stock['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a>';
		           } 
				  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	 
    }

	public function view($id)
	  {    
		
		$user_id=Session::get('user_id');
		$get_data = DB::table('tbl_purchase_requisition_header as riheader')
			->leftJoin('tbl_warehouse as warehouse', 'riheader.warehouse_id', '=', 'warehouse.id')
			->leftJoin('tbl_asset_department as department', 'riheader.department', '=', 'department.id')	
			->leftJoin('tbl_cost_center as cost_center', 'riheader.cost_center', '=', 'cost_center.id')	
			->leftJoin('tbl_project_masters as project_master', 'riheader.project_master', '=', 'project_master.id')			 
			->leftJoin('tbl_currency_type as currency', 'riheader.currency_id', '=', 'currency.id')
			->leftJoin('tbl_user', 'riheader.approved_by', '=', 'tbl_user.id')
			->leftJoin('tbl_user as u', 'riheader.cancel_by', '=', 'u.id')
			->leftJoin('tbl_user as us', 'riheader.created_user', '=', 'us.id')

			->select('riheader.*','riheader.id','department.name as names','department.department_code','warehouse.warehouse_name','project_master.project_no','project_master.project_description','warehouse.warehouse_code','currency.currency_notation','tbl_user.first_name','u.first_name as name','us.first_name as f_nam','cost_center.cost_center_code','cost_center.cost_center_name') 
			->where('riheader.id', '=',$id)->first();

		 
		   
		$get_data_details =DB::table('tbl_purchase_requisition_details')
			->leftJoin('tbl_material_master', 'tbl_purchase_requisition_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_requisition_details.uom', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_purchase_requisition_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
			->where('tbl_purchase_requisition_details.header_id', '=', $id)->get();
		  
		$get_quatation =DB::table('tbl_purchase_quatation_header')
		    ->leftJoin('tbl_currency_type', 'tbl_purchase_quatation_header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_supplier as supplier', 'tbl_purchase_quatation_header.supplier_id', '=', 'supplier.id')
    		->select('tbl_purchase_quatation_header.*','supplier.supplier_name','tbl_currency_type.currency_notation','supplier.supplier_code')
			->where('tbl_purchase_quatation_header.status', '=', 'Approved')
			->where('tbl_purchase_quatation_header.purchase_requisition_number', '=',$id)
			->get();
			 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->first();			  
		 		
		  return view('Purchase_Transaction.purchase_requisition_view',compact('get_data','get_data_details','login_user','get_quatation'));
		
	 }
	   
   public function add()
	{ 
	     $role=login_role_info();
	     $user_id=Session::get('user_id');	  
		 $result = DB::table('tbl_purchase_requisition_header')
		 ->select('tbl_purchase_requisition_header.purchase_requisition_number','tbl_purchase_requisition_header.id')->get()->sortByDesc('id')->first();
		 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code1 = $getcode->purchase_requisition_number;
		  }
		else
		  {
			 $getcode = $result->purchase_requisition_number; 
			 $last_code1 = ++$getcode;
		  } 
			 $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('warehouse_type' , [1,4,0]);
			 $department =AssetDepartmentModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 $project =DB::table('tbl_project_masters')->whereIn('status' , ['Completed','Upcoming','Ongoing'])->get();
			 $cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		   
			$material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();
			 
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first(); 
					 
				return view('Purchase_Transaction.purchase_requisition',compact('department','last_code1','material','login_user','project','warehouse','cost_center'));
	 }

	 public function edit($id)
	  {
		    $role=login_role_info();
		  
			$user_id=Session::get('user_id'); 
			$get_data = DB::table('tbl_purchase_requisition_header as riheader')
				->leftJoin('tbl_warehouse as warehouse', 'riheader.warehouse_id', '=', 'warehouse.id')
				->leftJoin('tbl_asset_department as department', 'riheader.department', '=', 'department.id')	
				->leftJoin('tbl_project_masters as project_master', 'riheader.project_master', '=', 'project_master.id')			 
				->leftJoin('tbl_currency_type as currency', 'riheader.currency_id', '=', 'currency.id') 
				->select('riheader.*','riheader.id','department.name as names','department.department_code','warehouse.warehouse_name','project_master.project_no','project_master.project_description','warehouse.warehouse_code','currency.currency_notation') 
				->where('riheader.id', '=',$id)->first();

			$material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)
			    ->where('status', '=', 'active')->get();
					  
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->first();

			$detail=DB::table('tbl_purchase_requisition_details')
				->select('tbl_purchase_requisition_details.*','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation')
				->leftJoin('tbl_material_master', 'tbl_purchase_requisition_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_requisition_details.uom', '=', 'tbl_unit_of_measurement.id')
				->where('tbl_purchase_requisition_details.header_id',$id)->get();

		    $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('warehouse_type' , [1,4,0]);

			$get_project =DB::table('tbl_project_masters')
			   	 ->select('tbl_project_masters.id','tbl_project_masters.project_no','tbl_project_masters.project_description')
				 ->get();

			$cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');
	
			return view('Purchase_Transaction.purchase_requisition_edit',compact('get_data','warehouse','material','login_user','detail','get_project','cost_center'));
	  }

	 public function get_supplier_data_edit($id)
	  {
             
			$supplier_name = SupplierModel::activeWithType($id)->get();
			 
            if($supplier_name){
				 
			foreach($supplier_name as $supplier_name_data)
			 {
				?>
				<option <?php if($id == $supplier_name_data->id)  echo 'selected'; ?>  value="<?php echo $supplier_name_data->id ?>"><?php echo $supplier_name_data->supplier_code.'-'.$supplier_name_data->supplier_name ?></option>
				<?php
			 }
			}
      }

	   
	public function check_stock_availbility_show($warehouse,$material_id,$row){
		//dd($warehouse,$material_id,$row);
		$stock_total = DB::table('tbl_warehouse_stock')
		->select('tbl_warehouse_stock.qty')
		->where('tbl_warehouse_stock.warehouse_id', $warehouse)
		->where('tbl_warehouse_stock.material_id', $material_id)
		->get()->first();

		 
		if($stock_total!='')
		{
		echo $stock_total->qty;
		exit;
		}else{
			echo '0';
		exit;
		}
	}

	 public function get_supplier_type($id)
	  {
             
			$supplier_name = SupplierModel::activeWithType($id)->get();
			 
            if($supplier_name){
				?> 
				<option value=""></option>  
				<?php
			foreach($supplier_name as $supplier_name_data)
			 {
				?>
				<option value="<?php echo $supplier_name_data->id ?>"><?php echo $supplier_name_data->supplier_code.'-'.$supplier_name_data->supplier_name ?></option>
				<?php
			 }
			}
      }

    public function save(Request $request)
	 {    
	       
		        
				$current = Carbon::now();
				$user_id=Session::get('user_id');			
				$login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id','tbl_user.company_id')
					->where('tbl_user.id', '=', $user_id)
					->get()->first();
		  
				$result = DB::table('tbl_purchase_requisition_header')
				      ->select('tbl_purchase_requisition_header.*')->get()->sortByDesc('id')->first();
					   
				if($result=='')
				 {
					$getcode = ManageCodeModel::where('id', 1)->first();
					$last_code1 = $getcode->purchase_requisition_number;
				 }
				else
				 {
					$getcode = $result->purchase_requisition_number; 
					$last_code1 = ++$getcode;
				 }
		  

				if($request->updated_id)
				 {
				   DB::beginTransaction();
				   try{
					 
					   $data3=array( 
						    'cost_center'        	    =>  $request->cost_center,
				            'total_gross'               =>  $request->gross_amount_totali,
							'total_vat'                 =>  $request->vat_amount_totali,
							'total_invoice_value'       =>  $request->invoice_amount_totali,
							'updated_at'                =>  $current,
							'updated_user'              =>  $user_id,
							'company_id'                =>  $login_user->company_id,
                         );
						
					 $header_id =DB::table('tbl_purchase_requisition_header')->where('id',$request->updated_id)->update($data3);
					
					$detaildfd= DB::table('tbl_purchase_requisition_details')
						->where('header_id', $request->updated_id)
						->get()->first();

				   if($detaildfd!='')   
					 {
						$detaildfd= DB::table('tbl_purchase_requisition_details')
							->where('header_id', $request->updated_id)
							->delete();   
					 }

					 if(count($request->material_name)>0)
						 {
							
						   foreach($request['material_name'] as $key => $n)
							 {
								
							   if($request->pruchase_quantity[$key ]!='')
								 {
									 
								    $data2=array(
										
										'header_id'        => $request->updated_id,	
										'material_id'      => $request->material_name[$key],										
										'uom'              => $request->uom[$key],
										'unite_price'      => $request->unit_price[$key],
										'requisition_qty'  => $request->requisition_quantity[$key],
										'purchase_qty'     => $request->pruchase_quantity[$key],										 
										'updated_at'       => $current,
										// 'base_qty'         => $request->packing_size[$key],
										'gross_total'      => $request->gross[$key],
										'vat'              => $request->vat[$key],
										'total'            => $request->total[$key],
									);
									 
									DB::table('tbl_purchase_requisition_details')->insert($data2); 
								} 
							 } 
	                     }


				 
				      DB::commit();
					  return redirect(route('purchase_requisition_list'))->with('successMessage','Purchase Requisition Updated Successfully');
				  }
				catch (\Exception $exception)
				 {
					 
					  DB::rollback();
					  return redirect(route('purchase_requisition_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.');
				 }

				}
				else
				{
				DB::beginTransaction();
				try{
					 
					
						if($request->department=='1'){
							$project = $request->project ;
						}else{
							$project = 'NULL' ;
						}
 
			           $data3=array( 
				 
							  'purchase_requisition_number'     =>  $last_code1,
							  'requisition_date'                =>  $request->requisition_date, 
						      'department'        			    =>  $request->department,
						      'cost_center'        			    =>  $request->cost_center,
							  'currency_id'             	    =>  $login_user->currency_id,							  
							  'warehouse_id'           		    =>  $request->warehouse,
							  'project_master'           	    =>  $project, 
							  'required_date'           	    =>  $request->required_date,
							  'remark'                  		=>  $request->comment,							 
							  'created_at'                		=>  $current,
							  'created_user'              		=>  $user_id,
							  'company_id'               		=>  $login_user->company_id,
                              'total_gross'              		=>  $request->gross_amount_totali,
							  'total_vat'                 		=>  $request->vat_amount_totali,
							  'total_invoice_value'       		=>  $request->invoice_amount_totali,

							 );
							 
			            $header_id =DB::table('tbl_purchase_requisition_header')->insertGetId($data3);
						 
						if(count($request->material_name)>0)
						 {							
						   foreach($request['material_name'] as $key => $n)
							 {			

							   if($request->pruchase_quantity[$key]!='')
								 {									 
								    $data2=array(
										'material_id'      => $request->material_name[$key],
										'header_id'        => $header_id,
										'uom'              => $request->uom[$key],
										'unite_price'      => $request->unit_price[$key],
										'requisition_qty'  => $request->requisition_quantity[$key],
										'purchase_qty'     => $request->pruchase_quantity[$key],										 
										'created_at'       => $current,
										'base_qty'         => $request->packing_size[$key],
										'gross_total'      => $request->gross[$key],
										'vat'              => $request->vat[$key],
										'total'            => $request->total[$key],
										
									);
									DB::table('tbl_purchase_requisition_details')->insert($data2); 
								} 
							 } 
	                     }

					    DB::commit();
					    return redirect(route('purchase_requisition_list'))->with('successMessage','Purchase Requisition Saved Successfully');
					}
				   catch (\Exception $exception)
					{
						   
						DB::rollback();
						
						if ($exception->getCode() == 23000) {
							 
							return redirect(route('purchase_requisition_list'))->with('alertMessage', 'Please Reload The Page And Try Again',''); 
						}else{
							return redirect(route('purchase_requisition_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
						}
						
					}
	        }
        }
  	 
	 public function get_material_alt_packing_size($id,$val)
	  {
	    $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        $alt_uom = explode(",",$material->alt_uom);
	    $key = array_search($id, $alt_uom);
	    $alt_alt_packing_size = explode(",",$material->alt_packing_size);
        echo $alt_alt_packing_size[$key].'-'.$material->material_category_new_id.'-'.$material->brand;	
	  }

	public function get_material_price($id,$val,$dist_id)
	 {	
		$p=0;
		$now = date('Y-m-d');
		$get_data_details =DB::table('tbl_pricing_plan as dheader')
				->leftJoin('tbl_new_price as details', 'dheader.id', '=', 'details.header_id')
				->select('details.*','dheader.id as pricing_id')
                ->where('dheader.price_applied_on','=',1)
				->where('details.material_id','=',$val)
				->where('details.uom_id','=',$id) 
				->whereDate('dheader.valid_from', '<=', $now ) 
				->whereDate('dheader.valid_to', '>=', $now ) 
			/* 	->whereRaw('FIND_IN_SET("'.$dist_id.'",dheader.distributor_id)')  */ 
				->where('dheader.status','=','active') 
				->orderBy('dheader.id', 'DESC')
				->get()
				->all();
				
				if(count($get_data_details)>0){
				   return $get_data_details[0]->new_price.'-'.$get_data_details[0]->pricing_id;
				}else{
					$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
                    $alt_uom = explode(",",$material->alt_uom);
					$key = array_search($id, $alt_uom);
					$alt_unit_price = explode(",",$material->alt_unit_price);
	               return $alt_unit_price[$key].'-'.$p;

				}
	         }
	 
	 public function get_material_detailsUom($id,$row)
           {
		  //dd($id);
			$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
			t1.alt_uom) WHERE t1.`id`='.$id.'');			
			$get_material_price=MaterialMasterModel::find($id);			
			$alt_unit_price = explode(",",$get_material_price->alt_unit_price);			
		   // dd($material_master);
			$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
		    foreach($material_master as $key=>$data)
			  {					
				?>
			<option <?php if($data->id == $material->uom)  echo 'selected'; ?> value="<?php echo $data->id; ?>">
				<?php echo $data->unit_notation; ?></option>
			<?php
							
				}
	        }

	public function material_vat($id)
	      {	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	  
				echo $material_vat->vat;
		exit;
	   }

	 public function order_get_supplier_tin($id)
	      {
		      $supplier_tin = DB::table('tbl_supplier')
			  ->leftJoin('tbl_payment_term', 'tbl_supplier.payment_term', '=', 'tbl_payment_term.id')
			  ->select('tbl_supplier.tin_number','tbl_supplier.payment_term as payment_term_id', 'tbl_payment_term.payment_term','tbl_payment_term.payment_code')
			  ->where('tbl_supplier.id', '=', $id)->where('tbl_supplier.status', '=', 'active')->first();
			 
		      echo $supplier_tin->tin_number.'-'.$supplier_tin->payment_term_id.'-'.$supplier_tin->payment_term.'-'.$supplier_tin->payment_code;
		      exit; 	 
	       } 

	 
	 public function get_material_order()
	     {
		$material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->where('unit_price', '>', 0)->get();
			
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
	 
 public function purchase_export($id)
	 {
		return Excel::download(new PurchaseOrderReportExport($id),'purchase_order.xlsx');		
        //return response()->json($get_data);
	 }
	 
	 public function purchase_export_pdf($id)
	     {
		 $user_id=Session::get('user_id');
		 $company_details = DB::table('tbl_purchase_order_header')
		 ->leftJoin('tbl_company', 'tbl_purchase_order_header.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->leftJoin('tbl_company_type', 'tbl_company.company_type', '=', 'tbl_company_type.id')
		 ->leftJoin('tbl_customer', 'tbl_company.id', '=', 'tbl_customer.company_id')
		// ->leftJoin('tbl_customer', 'tbl_customer.id', '=', 'tbl_purchase_order_header.distributor_id')
		 ->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')		
		 ->select('tbl_company.*','tbl_purchase_order_header.id as purhase_id', 'tbl_country.country_name','tbl_currency_type.currency_name','tbl_company_type.company_type_name','tbl_company_type.company_type_code','tbl_city.city_name','tbl_city.city_code','tbl_currency_type.currency_code','tbl_country.country_code','tbl_customer.tin_no')->where('tbl_purchase_order_header.id',$id)->first();
     //  dd($company_details); 

		$get_data =DB::table('tbl_purchase_order_header')
		  ->leftJoin('tbl_supplier as supplier', 'tbl_purchase_order_header.supplier_id', '=', 'supplier.id')
		  ->leftJoin('tbl_warehouse as warehouse', 'tbl_purchase_order_header.warehouse_id', '=', 'warehouse.id')
		  ->leftJoin('tbl_customer as customer', 'tbl_purchase_order_header.distributor_id', '=', 'customer.id')
		  ->leftJoin('tbl_company', 'tbl_purchase_order_header.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_country', 'supplier.country_id', '=', 'tbl_country.id')
		  ->leftJoin('tbl_city', 'supplier.city_id', '=', 'tbl_city.id')
          ->leftJoin('tbl_currency_type', 'tbl_purchase_order_header.currency_id', '=', 'tbl_currency_type.id')
		  ->leftJoin('tbl_payment_term', 'tbl_purchase_order_header.payment_term_id', '=', 'tbl_payment_term.id')
		  ->leftJoin('tbl_user', 'tbl_purchase_order_header.created_user', '=', 'tbl_user.id')
		  ->leftJoin('tbl_user as u', 'tbl_purchase_order_header.approved_by', '=', 'u.id')

		  ->select('tbl_purchase_order_header.*','supplier.supplier_name','supplier.address as add','supplier.email_id','supplier.contact_number','warehouse.warehouse_code','warehouse.warehouse_name','customer.customer_name', 'customer.customer_code','tbl_payment_term.payment_code','tbl_payment_term.payment_term','supplier.supplier_code','tbl_currency_type.currency_notation','customer.address','customer.email','customer.contact_no','customer.tin_no','tbl_company.company_name','tbl_company.company_logo','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_user.first_name','u.first_name as user','tbl_company.company_tin_no','supplier.supplier_name','supplier.supplier_name','tbl_country.country_name','tbl_city.city_name')->where('tbl_purchase_order_header.id', '=',$id)->get()->first();
		
		$get_data_details =DB::table('tbl_purchase_order_details')
		  ->leftJoin('tbl_material_master', 'tbl_purchase_order_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_order_details.uom', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_purchase_order_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
		  ->where('tbl_purchase_order_details.header_id', '=', $id)->get()->all();
		
		  $pdf=PDF::loadView('export.pdf.purchase_order_pdf',compact('get_data','get_data_details','company_details'));
		  
		  return $pdf->download('purchase_order.pdf');		
		
	   }
	 
	 

	public function close_pop(Request $request)
	   { 
		    DB::table('tbl_purchase_order_header')
			->where('id', $request->close_id)
			->update([
				'is_grn' => '1',
				'reason_type' => $request->reason_type 
				
				]);  
			//dd($request);
	    $temp=DB::table('tbl_temp_grn_header')
		->where('purchase_order_id', $request->close_id)->get()->all();
	
		if($temp!=''){
			
		  foreach($temp as $temm)
		   {
			   
			 DB::table('tbl_temp_grn_details')->where('header_id', '=', $temm->id)->delete();  
		   }
		     
		    DB::table('tbl_temp_grn_header')
			  ->where('purchase_order_id', $request->close_id)->delete();
		  }	
		  
		  return redirect(route('purchase_requisition_list'))->with('successMessage','Your Purchased Order Closed ');
	 }
	 
	  public function company_get_material_excise($id)
	     {	 
		$material_vat=MaterialMasterModel::get(['excise'])->sortByDesc('id')->first()->find($id);      
		echo $material_vat->excise;			
	     }
		
	 public function company_get_material_vat($id)
	    {	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);
		echo $material_vat->vat;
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
			$get_data = DB::table('tbl_purchase_requisition_header')
			->where('tbl_purchase_requisition_header.id', '=', $id)
			->update([  'status'         => 'Approved',
						'approved_date'  => $current,
						'approved_by'    => $user_id 
					]);  
	
		return redirect(route('purchase_requisition_list'))->with('successMessage','Purchase Requisition Approved Successfully');
	    
     	} 
			
	  
	 public function cancel_p_requisitions(Request $request)
		{ 
		   $current = Carbon::now()->format('Y-m-d H:i:s'); 
		  $user_id=Session::get('user_id');	
		  DB::table('tbl_purchase_requisition_header')
		   ->where('id', $request->route_id)
		   ->update([
					 'status'       		 => 'Rejected',
				     'cancel_by'    		 => $user_id,
				     'cancel_date'  		 => $current,
					 'rejected_reason'       => $request->reason_name
				   ]);
			return redirect(route('purchase_requisition_list'))->with('successMessage','Status 
			Rejected Successfully');			
		}	

		public function update_details_quation_toggle($id,$value,$rfq_id)
		 {
		      
                DB::beginTransaction();
				try{

					
					DB::table('tbl_purchase_requisition_header')
					->where('id', $id)
					->update(['toggle_id' => $value,'rfq_id' => $rfq_id ,'flag_quatation' => '1' ]);
					
					DB::commit();
					return response()->json(['success' => true], 200);
				} catch (\Exception $exception) {
					 
					DB::rollBack();
				
					return response()->json(['success' => false, 'error' => $exception->getMessage()], 500);
				} catch (\Throwable $exception) {
					 
					DB::rollBack();
				
					return response()->json(['success' => false, 'error' => $exception->getMessage()], 500);
				}
				 
		 }
}