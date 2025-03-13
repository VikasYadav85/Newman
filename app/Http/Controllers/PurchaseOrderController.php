<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrderModel;
use App\Models\SupplierModel;
use App\Models\SupplierTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\ProjectMaster;
use App\Models\CostCenterModel;
use App\Models\CustomerModel;
use App\Models\PaymentTermModel;
use App\Models\WarehouseModel;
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

class PurchaseOrderController extends Controller 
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

		
			$get_data = DB::select("SELECT riheader.*,riheader.id as close_id, supplier.supplier_name,supplier.supplier_code,warehouse.warehouse_name,warehouse.warehouse_code,customer.customer_name,customer.customer_code,
			currency.currency_notation
			
			FROM tbl_purchase_order_header as riheader
			LEFT JOIN tbl_supplier as supplier on riheader.supplier_id=supplier.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_customer as customer on riheader.distributor_id=customer.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id
			WHERE riheader.id IS NOT NULL ".$where."ORDER BY ID DESC ");
		 
		  return view('Purchase_Transaction.purchase_order_list',compact('get_data','supplier_name','supliertype'));
	  }


	  public function purchase_order_list_ajax(Request $request)
       {
		 
		if ($request->ajax()) {
			 
			$role = login_role_info();
			$current_date=date("Y-m-d");	
			 
               $get_data = DB::table('tbl_purchase_order_header as riheader')
			   ->leftJoin('tbl_warehouse as warehouse', 'riheader.warehouse_id', '=', 'warehouse.id')
			   ->leftJoin('tbl_supplier as supplier', 'riheader.supplier_id', '=', 'supplier.id')
			   ->leftJoin('tbl_customer as customer', 'riheader.distributor_id', '=', 'customer.id')
			   ->leftJoin('tbl_currency_type as currency', 'riheader.currency_id', '=', 'currency.id')
			    ->select('riheader.*','riheader.id','supplier.supplier_name','supplier.supplier_code','warehouse.warehouse_name',
				'warehouse.warehouse_code','customer.customer_name','customer.customer_code','currency.currency_notation') 
			    ->orderBy('id', 'DESC');

				if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdate') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
		    	}
				 
               if($request->get('order_type') != ''){
				    
                   $get_data->where('riheader.order_type' ,$request->get('order_type')); 
               }
  
			if($role->is_route_access==1)
			{
				 
				$get_data->whereIn('riheader.distributor_id',explode(",",$role->distributor_id));
				 
			}
			   $get_filtered_data=$get_data->get()->all();
			   
			   $warehouse_stock=array();
			 	foreach($get_filtered_data as $key=>$get_filter){
					$order_type='';
					 
					 if($get_filter->order_type==1)
					 {
						 $order_type='Manufacturer'; 
					 }
					 else if($get_filter->order_type==2)
					 {
						 $order_type='Service Provider';
					 }
					 else if($get_filter->order_type==3)
					 {
						 $order_type='Local Supplier';
					 }
					 else if($get_filter->order_type==4)
					 {
						 $order_type='Import Supplier';
					 }

					 $status='';
					 
					 if($get_filter->status==1)
					 {
						 $status='Delivered'; 
						 $class='text-primary fw-bolder';
					 }
					 else if($get_filter->status==2)
					 {
						 $status='Invoice';
						 $class='text-info fw-bolder';
					 }
					 
					 else if($get_filter->status==5)
					 {
						 $status='Partially GRN';
						 $class='text-info fw-bolder';
					 }
					 else if($get_filter->status==6)   
					 {
						 $status='GRN Completed';
						 $class='text-success fw-bolder';
					 }
					 else if($get_filter->status==7)
					 {
						 $status='Partially Invoice';
						 $class='text-info fw-bolder';
					 }
					 else if($get_filter->status==0)
					 {
						 $status='Pending';
						 $class='text-warning fw-bolder';
					 }
					 else if($get_filter->status==8)
					 {
						 $status='Approved';
						 $class='text-success fw-bolder';
					 }
					 else if($get_filter->status==9)
					 {
						 $status='Rejected';
						 $class='text-danger fw-bolder';
					 }

					 if($get_filter->grn_status=='pending')
					  {
						 $class1='text-warning fw-bolder';
					  }
					  if($get_filter->grn_status=='Fully Received')
					  {
						 $class1='text-success fw-bolder';
					  }
					  

                 $warehouse_stock[$key]['purchase_order_number']=$get_filter->purchase_order_number;
				 $warehouse_stock[$key]['p_order_date'] = date('d-m-Y',strtotime($get_filter->p_order_date));
				 $warehouse_stock[$key]['delivery_date'] = date('d-m-Y',strtotime($get_filter->delivery_date));
				 $warehouse_stock[$key]['order_type']=$order_type;
				 $warehouse_stock[$key]['supplier']=$get_filter->supplier_code .'-'.$get_filter->supplier_name;
                 $warehouse_stock[$key]['customer_name']=$get_filter->customer_name;
                 $warehouse_stock[$key]['warehouse_name']    = $get_filter->warehouse_code .'-'.$get_filter->warehouse_name;
                 $warehouse_stock[$key]['total_invoice_value'] =   $get_filter->currency_notation .' '.  number_format($get_filter->total_invoice_value,2) ;
                 $warehouse_stock[$key]['status']=$status;
                 $warehouse_stock[$key]['class_name']=$class;
                 $warehouse_stock[$key]['class_names']=$class1;
                 $warehouse_stock[$key]['grn_status']=ucfirst($get_filter->grn_status); 
				 $warehouse_stock[$key]['id'] = $get_filter->id ; 
				}
			 
			  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="purchase_order_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
				  if($warehouse_stock['status']=='Pending')
		           {
			
			        $edit_button .= '<a class="dropdown-item" href="purchase_order_edit/' .$warehouse_stock['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a>';
		           }

				   $edit_button .='<a class="dropdown-item" href="purchase_export/' .$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="purchase_export_pdf1/'.$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	 
    }

    public function get_requisition_details($requisition,$flag)
	 {
			$get_requisition_header = DB::table('tbl_purchase_requisition_header as riheader')
				->leftJoin('tbl_warehouse as warehouse', 'riheader.warehouse_id', '=', 'warehouse.id')
				->leftJoin('tbl_asset_department as department', 'riheader.department', '=', 'department.id')	
				->leftJoin('tbl_project_masters as project_master', 'riheader.project_master', '=', 'project_master.id')			 
				->leftJoin('tbl_currency_type as currency', 'riheader.currency_id', '=', 'currency.id')
				->leftJoin('tbl_user as us', 'riheader.created_user', '=', 'us.id')	
				->leftjoin('tbl_cost_center', 'riheader.cost_center', '=', 'tbl_cost_center.id')

				->select('riheader.*','riheader.id','department.name as names','department.department_code','warehouse.warehouse_name','project_master.project_no','project_master.project_description','warehouse.warehouse_code','currency.currency_notation','us.first_name as f_nam','tbl_cost_center.cost_center_code','tbl_cost_center.cost_center_name') 
				->where('riheader.flag_quatation', '=', '0')
				->where('riheader.status', '=', 'Approved')
				->where('riheader.id', '=',$requisition)
				->get()->first(); 

			 $get_requisition_details =DB::table('tbl_purchase_requisition_details')
				->leftJoin('tbl_material_master', 'tbl_purchase_requisition_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_requisition_details.uom', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_purchase_requisition_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
				->where('tbl_purchase_requisition_details.header_id', '=', $requisition)->get()->all();
			 

			$result = DB::table('tbl_purchase_order_header')
			->select('tbl_purchase_order_header.*')->get()->sortByDesc('id')->first();
				
			if($result=='')
			    {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code1 = $getcode->purchase_order_code;
			    }
			   else
			    {
				$getcode = $result->purchase_order_number; 
				$last_code1 = ++$getcode;
			    } 

				$user_id=Session::get('user_id');
				$supplier_manufacturer =DB::table('tbl_supplier')
				->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
				->where('supplier_type_id', 1)
				->where('status', '=', 'active')
				->get()->first();
			 
				$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
				$warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('warehouse_type' , [1,4,0]);
				//dd($warehouse);
				$material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('status', '=', 'active');
				
				$get_project =DB::table('tbl_project_masters')
				->select('tbl_project_masters.id','tbl_project_masters.project_no','tbl_project_masters.project_description')
				->get()->all();

				$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

				$get_requisition = DB::table('tbl_purchase_requisition_header')
				->select('tbl_purchase_requisition_header.purchase_requisition_number','tbl_purchase_requisition_header.id')
				->where('tbl_purchase_requisition_header.status', 'Approved')
				->where('tbl_purchase_requisition_header.flag_quatation', '=', '0')
				->get();
			
			return view('Purchase_Transaction.purchase_order',compact('get_requisition_header','get_requisition','get_requisition_details','last_code1','supplier_manufacturer','supliertype','warehouse','material','get_project','get_requisition','login_user'));
	    }

   public function add()
	{ 
	 
	      $role=login_role_info();
		  
		  if($role->is_route_access==1)
			{
				$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get(); 
			}
			else{
				$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->get(); 
			}
 
	     $user_id=Session::get('user_id');	  
		 $result = DB::table('tbl_purchase_order_header')
		 ->select('tbl_purchase_order_header.*')->get()->sortByDesc('id')->first();
			 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code1 = $getcode->purchase_order_code;
		  }
		else
		  {
			 $getcode = $result->purchase_order_number; 
			 $last_code1 = ++$getcode;
		  }
		 
		    $supplier_manufacturer =DB::table('tbl_supplier')
				->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
				->where('supplier_type_id', 1)
				->where('status', '=', 'active')
				->get()->first();
			 
			 $supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('warehouse_type' , [1,4,0]);
		   
			$material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();
			
			$get_project =DB::table('tbl_project_masters')
			->select('tbl_project_masters.id','tbl_project_masters.project_no','tbl_project_masters.project_description')
			 ->get()->all();

			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

			$get_requisition = DB::table('tbl_purchase_requisition_header')
				->select('tbl_purchase_requisition_header.purchase_requisition_number','tbl_purchase_requisition_header.id')
				->where('tbl_purchase_requisition_header.status', 'Approved')
				->where('tbl_purchase_requisition_header.flag_quatation', '=', '0')
				->get();

			$purchase_order=DB::table('tbl_purchase_quatation_header')
			    ->select('tbl_purchase_quatation_header.purchase_quatation_no','tbl_purchase_quatation_header.id','tbl_purchase_quatation_header.purchase_quatation_date','tbl_supplier.supplier_name','tbl_purchase_requisition_header.purchase_requisition_number',)
			    ->leftJoin('tbl_purchase_requisition_header', 'tbl_purchase_quatation_header.id', '=', 'tbl_purchase_requisition_header.rfq_id')
			    ->leftJoin('tbl_supplier', 'tbl_purchase_quatation_header.supplier_id', '=', 'tbl_supplier.id')
                ->where('tbl_purchase_requisition_header.toggle_id','=','1')
                ->where('tbl_purchase_requisition_header.flag_quatation','=','1')
                ->where('tbl_purchase_quatation_header.flag_p_order','0')
                ->where('tbl_purchase_quatation_header.status','Approved')
				->get();
			 $cost_center =CostCenterModel::all()->sortByDesc('id')->where('status', '=', 'active');
			  
				return view('Purchase_Transaction.purchase_order',compact('purchase_order','get_requisition','supplier_manufacturer','last_code1','get_project','material','login_user','supliertype','warehouse','cost_center'));
	 }
 
	 public function edit($id)
	  {
		    $role=login_role_info();
		  
			$purchase_order=DB::table('tbl_purchase_quatation_header')
			    ->select('tbl_purchase_quatation_header.purchase_quatation_no','tbl_purchase_quatation_header.id','tbl_purchase_quatation_header.purchase_quatation_date','tbl_supplier.supplier_name','tbl_cost_center.cost_center_code','tbl_cost_center.cost_center_name')
				->leftjoin('tbl_cost_center', 'tbl_purchase_quatation_header.cost_center', '=', 'tbl_cost_center.id')
			    ->leftJoin('tbl_purchase_requisition_header', 'tbl_purchase_quatation_header.id', '=', 'tbl_purchase_requisition_header.rfq_id')
			    ->leftJoin('tbl_supplier', 'tbl_purchase_quatation_header.supplier_id', '=', 'tbl_supplier.id')
                ->where('tbl_purchase_requisition_header.toggle_id','=','1')
                ->where('tbl_purchase_quatation_header.status','Approved')
				->get();

		   if($role->is_route_access==1)
			  {
				  $distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get(); 
			  }
			  else{
				  $distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->get(); 
			  }


			$user_id=Session::get('user_id');	  
			$result = DB::table('tbl_purchase_order_header')
					->select('tbl_purchase_order_header.*','tbl_payment_term.payment_code','tbl_payment_term.payment_term','tbl_cost_center.cost_center_code','tbl_cost_center.cost_center_name')
				->leftjoin('tbl_cost_center', 'tbl_purchase_order_header.cost_center_id', '=', 'tbl_cost_center.id')
					->leftJoin('tbl_payment_term', 'tbl_purchase_order_header.payment_term_id', '=', 'tbl_payment_term.id')
					->where('tbl_purchase_order_header.id',$id)->get()->sortByDesc('tbl_purchase_order_header.id')->first();
				 
			$supplier_manufacturer =DB::table('tbl_supplier')
				->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
				->where('supplier_type_id', 1)
				->where('status', '=', 'active')
				->get()->first();
				 
			$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 // $paymantterm =PaymentTermModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('id',$result->payment_term_id);
			 
			$material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();
					  
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

			$detail=DB::table('tbl_purchase_order_details')
				->select('tbl_purchase_order_details.*','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation')
				->leftJoin('tbl_material_master', 'tbl_purchase_order_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_order_details.uom', '=', 'tbl_unit_of_measurement.id')
				->where('tbl_purchase_order_details.header_id',$id)->get();
            // dd($detail);
			$warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('warehouse_type' , [1,4,0]);
			$get_project =DB::table('tbl_project_masters')
			   ->select('tbl_project_masters.id','tbl_project_masters.project_no','tbl_project_masters.project_description')
				->get()->all();
 
	
			return view('Purchase_Transaction.purchase_order_edit',compact('result','supplier_manufacturer','supliertype','warehouse','material','login_user','distibutor','detail','get_project','purchase_order'));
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

	  public function get_supplier_type_rfq($id)
	  {
             
			$supplier_name = SupplierModel::leftjoin('tbl_purchase_quatation_header','tbl_supplier.id','tbl_purchase_quatation_header.supplier_id')
			->where('tbl_purchase_quatation_header.id',$id)
			->get();
			 
            if($supplier_name){
				?> 
				<option value=""></option>  
				<?php
			foreach($supplier_name as $supplier_name_data)
			 {
				?>
				<option value="<?php echo $supplier_name_data->supplier_id ?>"><?php echo $supplier_name_data->supplier_code.'-'.$supplier_name_data->supplier_name ?></option>
				<?php
			 }
			}
      }

    public function save(Request $request)
	 {    
		 
		        ini_set('memory_limit', '-1');
				
				$material_name        =explode(",",$request->material_name);
				$material_names       =explode(",",$request->material_names);
				$material_names_id    =explode(",",$request->material_names_id);
				$uom                  =explode(",",$request->uom);
				$uoms                 =explode(",",$request->uoms);
				$quantity             =explode(",",$request->quantity);
				$price                =explode(",",$request->price);
				$packing_size         =explode(",",$request->packing_size);
				$discount             =explode(",",$request->discount);
				$discount_id          =explode(",",$request->discount_id);
				$vat                  =explode(",",$request->vat);
				$excise               =explode(",",$request->excise);
				$total                =explode(",",$request->total);
				$gross                =explode(",",$request->gross);
				$pr_qty_name          =explode(",",$request->pr_qty_name);
				$unite_price_name     =explode(",",$request->unite_price_name);
				$lead_time_name       =explode(",",$request->lead_time_name);
				$total_name           =explode(",",$request->total_name);
				$base_qty_name       =explode(",",$request->base_qty_name);
				$current = Carbon::now();
				$user_id=Session::get('user_id');			
				$login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id','tbl_user.company_id')
					->where('tbl_user.id', '=', $user_id)
					->get()->first();
		  
				$result = DB::table('tbl_purchase_order_header')
				      ->select('tbl_purchase_order_header.*')->get()->sortByDesc('id')->first();
					
				if($result=='')
				 {
					$getcode = ManageCodeModel::where('id', 1)->first();
					$last_code1 = $getcode->purchase_order_code;
				 }
				else
				 {
					$getcode = $result->purchase_order_number; 
					$last_code1 = ++$getcode;
				 }
		  
				$date = str_replace('/', '-', $request->delivery_date);
				$newDate = date("Y-m-d", strtotime($date));
				$supplier_id=null; 
				$supplier_payemnt_term=null;
				// if($request->order_type==1)
				//  {
				// 	$supplier_id=$request->supplier_namea;
				// 	$supplier_payemnt_term=$request->payment_term1;
 
				//  }
				// else
				//  {
					$supplier_id=$request->supplier_name;
					$supplier_payemnt_term=$request->payment_term1;
				//  }

				if($request->updated_id)
				 {
					
				   DB::beginTransaction();
				   try{
					//dd($request);
					if($request->purchase_reference=='3'){
						 
					    
						$data3=array( 
							//delivery_date p_order_date
							'p_order_date'              =>  $request->p_order_date, 
							'delivery_date'             =>  $newDate,
							'order_type'                =>  $request->order_type,
							'cost_center_id'            => $request->cost_center_id ? 	$request->cost_center_id:null,	
							'purchase_reference'        =>  $request->purchase_reference,
							'total_gross'               =>  $request->gross_amount_totalis,
							'excise_total'              =>  $request->excise_totalis,
							'total_vat'                 =>  $request->vat_amount_totalis,
							'total_invoice_value'       =>  $request->invoice_amount_totalis,
							'purchase_quatation_date'   =>  $request->purchase_quatation_date,
							'purchase_quatation_no'     =>  $request->purchase_quatation_no,
							'updated_at'                =>  $current,
							'updated_user'              =>  $user_id,
						   );
						  // dd($data3);
					  $header_id =DB::table('tbl_purchase_order_header')->where('id',$request->updated_id)->update($data3);

					 }else{

					   $data3=array( 
						    'p_order_date'              =>  $request->p_order_date, 
							'delivery_date'             =>  $newDate,
				 
						 	'total_gross'               =>  $request->gross_amount_totali,
							'excise_total'              =>  $request->excise_totali,
							'total_vat'                 =>  $request->vat_amount_totali,
							'total_discount'            =>  $request->discount_amount_totali,
							'payment_term_id'           =>  $supplier_payemnt_term,
							'total_invoice_value'       =>  $request->invoice_amount_totali,
							'purchase_quatation_date'   => $request->purchase_quatation_date,
							'purchase_quatation_no'     =>  $request->purchase_quatation_no,
							'updated_at'                =>  $current,
							'updated_user'              =>  $user_id,
							'company_id'                =>  $login_user->company_id,
                         );
				
					  $header_id =DB::table('tbl_purchase_order_header')->where('id',$request->updated_id)->update($data3);
					 }
					$detaildfd= DB::table('tbl_purchase_order_details')
						->where('header_id', $request->updated_id)
						->get()->first();
				   if($detaildfd!='')   
					 {
						$detaildfd= DB::table('tbl_purchase_order_details')
							->where('header_id', $request->updated_id)
							->delete();   
					 }
                     
					 if($request->purchase_reference=='3'){
						$filtered_material_names = array_filter($material_names);
						$filtered_material_names_id = array_filter($material_names_id);
						 		 
                        if (!empty($filtered_material_names)) {
						if(count($material_names)>0)
						 {			
						  foreach($material_names as $key1 => $n)
							{								
																
								   $data2=array(
									   'material_id'          => $material_names[$key1],
									   'header_id'            => $request->updated_id,
									   'uom'                  => $uoms[$key1],
									   'pr_qty'               => $pr_qty_name[$key1],
									   'unite_price'          => $unite_price_name[$key1],
									   'lead_time'            => $lead_time_name[$key1],
									   'total'                => $total_name[$key1],
									   'excise_amount'        => 0,
									   'quantity'             => 0,
									   'base_qty'             => 0,
									   'discount'             => 0,
									   'discount_id'          => 0,
									   'updated_at'           => $current,
									   'requisition_quantity' => 0,
									   'pruchase_quantity'    => 0,
								   );
								   
								   DB::table('tbl_purchase_order_details')->where('header_id',$request->updated_id)->insert($data2); 
							} 
						}
					}
					if (!empty($filtered_material_names_id)) {
						if(count($material_names_id)>0)
						 {							
						  foreach($material_names_id as $key1 => $n)
							{								
																
								   $data2=array(
									   'material_id'          => $material_names_id[$key1],
									   'header_id'            => $request->updated_id,
									   'uom'                  => $uoms[$key1],
									   'pr_qty'               => $pr_qty_name[$key1],
									   'unite_price'          => $unite_price_name[$key1],
									   'lead_time'            => $lead_time_name[$key1],
									   'total'                => $total_name[$key1],
									   'excise_amount'        => 0,
									   'quantity'             => 0,
									   'base_qty'             => 0,
									   'discount'             => 0,
									   'discount_id'          => 0,
									   'updated_at'           => $current,
									   'requisition_quantity' => 0,
									   'pruchase_quantity'    => 0, 
								   );
								   
								   DB::table('tbl_purchase_order_details')->where('header_id',$request->updated_id)->insert($data2); 
							} 
						}
					  }
					 }
					   else{     
						if(count($material_name)>0)
						{
							
							foreach($material_name as $key => $n)
							{ 
								
								if($quantity[$key]!='')
								{
									$data2=array(
										'material_id'      => $material_name[$key],
										'header_id'        => $request->updated_id,
										'uom'              => $uom[$key],
										'unite_price'      => $price[$key],
										'gross_total'      => $gross[$key],
										'vat'              => $vat[$key],
										'total'            => $total[$key],
										'excise_amount'    => $excise[$key],
										'quantity'         => $quantity[$key],
										'base_qty'         => $packing_size[$key],
										'discount'         => $discount[$key],
										'discount_id'      => $discount_id[$key],
										'updated_at'       => $current,
									);
								
										DB::table('tbl_purchase_order_details')->where('header_id',$request->updated_id)->insert($data2); 
								} 
							} 
						}
					}
				      DB::commit();
			          return ajax_response(true, [],'','Purchase Order Updated Successfully', $this->success);           

				  }
				catch (\Exception $exception)
				 {
					 
					  DB::rollback();
					  return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
				 }

				}
				else
				{
				DB::beginTransaction();
				try{
					  
					if($request->purchase_reference=='1'){
						$p_rquisition_no 		 = $request->p_rquisition_no;
						$requisition_date 		 = $request->requisition_date;
						$department 			 = $request->department;
						$required_date 			 = $request->required_date;
						$prject_master			 = $request->project_master;
						 
					}else{
						$prject_master    		 = 'NULL'; 
						$p_rquisition_no 		 = 'NULL';
						$requisition_date 		 = 'NULL';
						$department 			 = 'NULL';
						$required_date 			 = 'NULL';
						 
					}
					if($request->excise_totali !=''){
						$exices_total = $request->excise_totali;
					}else{
						$exices_total = '0';
					}

					if($request->discount_amount_totali !=''){
						$discount_total = $request->discount_amount_totali;
					}else{
						$discount_total = '0';
					}
					// dd($request);
					if($request->purchase_reference=='3'){

						
						DB::table('tbl_purchase_quatation_header')
						->where('tbl_purchase_quatation_header.id', '=', $request->purchase_quatation_no)
						->update(['flag_p_order'  => '1']);  
					    
			              $data3=array( 
							
							  'purchase_order_number'     =>  $last_code1,
						      'purchase_reference'        =>  $request->purchase_reference,
							  'currency_id'               =>  $login_user->currency_id,
							  'p_order_date'              =>  $request->p_order_date, 
							  'warehouse_id'              =>  $request->warehousess,
							  'order_type'                =>  $request->order_type,
							  'supplier_id'               =>  $request->supplier_names,
							  'delivery_date'             =>  $newDate,
							  'cost_center_id'                    =>  $request->pq_cost_center_id,
							  'remark'                    =>  $request->comment,
							  'total_gross'               =>  $request->gross_amount_totalis,
							  'excise_total'              =>  $request->excise_totalis,
							  'total_vat'                 =>  $request->vat_amount_totalis,
							  'payment_term_id'           =>  $supplier_payemnt_term,
							  'total_invoice_value'       =>  $request->invoice_amount_totalis,
							  'created_at'                =>  $current,
							  'created_user'              =>  $user_id,
							  'company_id'                =>  $login_user->company_id,
							  'requisition_date'          =>  $request->requisition_date,
							  'purchase_quatation_date'   =>  $request->purchase_quatation_date,
							  'purchase_quatation_no'     =>  $request->purchase_quatation_no,
							  'p_rquisition_no'           =>  $request->p_rquisition_no1,

							 );
							// dd($data3);
			            $header_id =DB::table('tbl_purchase_order_header')->insertGetId($data3);

					   }else{
						//$costcenter = 0;
						if($request->purchase_reference=='1'){
						$costcenter =	$request->pr_cost_center_id;
						}else if($request->purchase_reference=='2'){
							$costcenter =	$request->cost_center;
						}
						DB::table('tbl_purchase_requisition_header')
						->where('tbl_purchase_requisition_header.id', '=', $request->p_rquisition_no)
						->update(['status'  => 'Order' , 'flag_quatation'  => '1']);  
						 
			              $data3=array(  
				 
							  'purchase_order_number'     =>  $last_code1,
							  'project_master'            =>  $prject_master, 
						      'purchase_reference'        =>  $request->purchase_reference,
							  'currency_id'               =>  $login_user->currency_id,
							//'distributor_id'            =>  $request->distributor,
							  'p_order_date'              =>  $request->p_order_date, 
							  'warehouse_id'              =>  $request->warehouse,
							  'order_type'                =>  $request->order_type,
							  'supplier_id'               =>  $supplier_id,
							  'delivery_date'             =>  $newDate,
							  'remark'                    =>  $request->comment,
							  'pricing_plan_id'           =>  $request->pricing_plan_applied,
							  'total_gross'               =>  $request->gross_amount_totali,
							  'excise_total'              =>  $exices_total,
							  'total_vat'                 =>  $request->vat_amount_totali,
							  'total_discount'            =>  $discount_total,
							  'payment_term_id'           =>  $supplier_payemnt_term,
							  'total_invoice_value'       =>  $request->invoice_amount_totali,
							  'created_at'                =>  $current,
							  'created_user'              =>  $user_id,
							  'company_id'                =>  $login_user->company_id,
							  'p_rquisition_no'           =>  $p_rquisition_no,
							  'requisition_date'          =>  $requisition_date,
							  'department'                =>  $department,
							  'required_date'             =>  $required_date,
							  'purchase_quatation_date'   => $request->purchase_quatation_date,
							  'purchase_quatation_no'     =>  $request->purchase_quatation_no,
							  'cost_center_id'            =>  $costcenter,
							 
							 );
							// dd($data3);
			            $header_id =DB::table('tbl_purchase_order_header')->insertGetId($data3);

					   }

						if($request->purchase_reference=='1'){
		                      
						  if(count($material_name)>0)
						     {							
						     foreach($material_name as $key => $n)
							    {	
									 							
							   if($quantity[$key]!='')
								 {		
										if($excise[$key] !=''){
											$exices =$excise[$key];
										}else{
											$exices = '0';
										}
										if($packing_size[$key] !=''){
											$base_qty =$packing_size[$key];
										}else{
											$base_qty = '0';
										}

								    $data2=array(
										'material_id'        => $material_name[$key],
										'header_id'          => $header_id,
										'uom'                => $uom[$key],
										'unite_price'        => $price[$key],
										'gross_total'        => $gross[$key],
										'vat'                => $vat[$key],
										'total'              => $total[$key],
										'excise_amount'      => $exices,
										'quantity'           => $quantity[$key],
										'base_qty'           => $base_qty,
										'discount'           => $discount[$key],
										'discount_id'        => $discount_id[$key],
										'created_at'         => $current, 
										'pruchase_quantity'  => $quantity[$key], 
									    );
									   
									DB::table('tbl_purchase_order_details')->insert($data2); 
								 } 
							  } 
	                        }
						}
						if($request->purchase_reference=='2'){

					  if(count($material_name)>0)
						    {							
						   foreach($material_name as $key1 => $n)
							 {								
							   if($quantity[$key1]!='')
								 {									 
								    $data2=array(
										'material_id'      => $material_name[$key1],
										'header_id'        => $header_id,
										'uom'              => $uom[$key1],
										'unite_price'      => $price[$key1],
										'gross_total'      => $gross[$key1],
										'vat'              => $vat[$key1],
										'total'            => $total[$key1],
										'excise_amount'    => $excise[$key1],
										'quantity'         => $quantity[$key1],
										'base_qty'         => $packing_size[$key1],
										'discount'         => $discount[$key1],
										'discount_id'      => $discount_id[$key1],
										'created_at'       => $current,

										'requisition_quantity' => '0',
										'pruchase_quantity'    => '0',
									);									 
									DB::table('tbl_purchase_order_details')->insert($data2); 
								} 
							 } 
	                     }
						}
						if($request->purchase_reference=='3'){
						 if(count($material_names)>0)
						  {							
						   foreach($material_names as $key1 => $n)
							 {															    								 
								    $data2=array(
										'material_id'          => $material_names[$key1],
										'header_id'            => $header_id,
										'uom'                  => $uoms[$key1],
										'pr_qty'               => $pr_qty_name[$key1],
										'unite_price'          => $unite_price_name[$key1],
										'lead_time'            => $lead_time_name[$key1],
										'total'                => $total_name[$key1],
										'excise_amount'        => '0',
										'quantity'             => $pr_qty_name[$key1],
										'base_qty'             => $base_qty_name[$key1],
										'discount'             => '0',
										'discount_id'          => '0',
										'created_at'           => $current,
                                        'requisition_quantity' => '0',
										'pruchase_quantity'    => '0',
									);
									 // dd($data2);
									DB::table('tbl_purchase_order_details')->insert($data2); 
							 } 
	                     }
						}

					    DB::commit();
						return ajax_response(true, [],'',' Purchase Order Uploaded Successfully', $this->success);
					}
					catch (\Exception $exception) {
                          
						DB::rollback();
					
						if ($exception->getCode() == 23000)
						 {
						   return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
						 }
						else
						 {
						   return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
						 }
						
					} catch (\Throwable $exception) {
						 
						DB::rollback();
					 
						return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
					}
	        }
        }

   public function view($id)
	  {    
	 
	     $details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 $warehouse=explode(",",$login_details['warehouse_id']);
		 $route=explode(",",$login_details['route_id']);
		 $purchase_order=DB::TABLE('tbl_purchase_quatation_header')
		 ->where('status','Approved')->get();
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_purchase_order_header')
		  ->leftJoin('tbl_supplier as supplier', 'tbl_purchase_order_header.supplier_id', '=', 'supplier.id')
		  ->leftJoin('tbl_warehouse as warehouse', 'tbl_purchase_order_header.warehouse_id', '=', 'warehouse.id')
		  ->leftJoin('tbl_customer as customer', 'tbl_purchase_order_header.distributor_id', '=', 'customer.id')
		  ->leftJoin('tbl_currency_type', 'tbl_purchase_order_header.currency_id', '=', 'tbl_currency_type.id')
		  ->leftJoin('tbl_payment_term', 'tbl_purchase_order_header.payment_term_id', '=', 'tbl_payment_term.id')
		  ->leftJoin('tbl_user', 'tbl_purchase_order_header.approved_by', '=', 'tbl_user.id')
		  ->leftJoin('tbl_user as u', 'tbl_purchase_order_header.cancel_by', '=', 'u.id')
		  ->leftJoin('tbl_user as us', 'tbl_purchase_order_header.created_user', '=', 'us.id')
		  ->leftJoin('tbl_project_masters', 'tbl_purchase_order_header.project_master', '=', 'tbl_project_masters.id')
		  ->leftjoin('tbl_cost_center', 'tbl_purchase_order_header.cost_center_id', '=', 'tbl_cost_center.id')

			 
		  ->select('tbl_purchase_order_header.*','supplier.supplier_name', 'warehouse.warehouse_code','warehouse.warehouse_name','customer.customer_name', 'customer.customer_code','tbl_payment_term.payment_code','tbl_payment_term.payment_term','supplier.supplier_code','tbl_currency_type.currency_notation','tbl_user.first_name','u.first_name as name','us.first_name as f_nam','tbl_project_masters.project_no','tbl_project_masters.project_description','tbl_cost_center.cost_center_code','tbl_cost_center.cost_center_name')->where('tbl_purchase_order_header.id', '=',$id)->get()->first();
	   
		  $order_type='';
		  if($get_data->order_type==1)
		  {
			  $order_type='Manufacturer'; 
		  }
		  else if($get_data->order_type==2)
		  {
			  $order_type='Service Provider';
		  }
		  else if($get_data->order_type==3)
		  {
			  $order_type='Local Supplier';
		  }
		  else if($get_data->order_type==4)
		  {
			  $order_type='Import Supplier';
		  }

		if (!is_object($get_data)) {
			return redirect(route('purchase_order_list'))->with('successMessage', "No Record Found");
			  } 
		$get_data_details =DB::table('tbl_purchase_order_details')
		  ->leftJoin('tbl_material_master', 'tbl_purchase_order_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_order_details.uom', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_purchase_order_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
		  ->where('tbl_purchase_order_details.header_id', '=', $id)->get()->all();
		 
		$fields = array();
		$return_data1 = array();
	 
	    $get_data1=DB::table('tbl_good_receipt_note_header as rd')
	            ->select(
				          'rd.id',
						  'rd.purchase_order_id',
						  'rd.grn_code',
						  'rd.created_at',
						)
						->where('rd.purchase_order_id', '=', $id)
				->get(); 
		
             				  
		 if($get_data1!='')
	       {	 
	        foreach($get_data1 as $key => $details)	
		    {
				$return_data1[$key]['id']                           = $details->id;
				$return_data1[$key]['purchase_order_id']            = $details->purchase_order_id;
				$return_data1[$key]['grn_code']                     = $details->grn_code;
				$return_data1[$key]['created_at']                   = $details->created_at;
				
			$get_material_data=DB::table('tbl_good_receipt_note_details')
			->leftJoin('tbl_material_master', 'tbl_good_receipt_note_details.material_id', '=', 'tbl_material_master.id')
			->where('header_id','=',$details->id) 
			->get(); 
			
		 if($get_material_data!='') 
		  {
			  
		  	foreach($get_material_data as $key1 => $load_details1)	
		      {
				 
				$fields[$key1] = 
                  array( //this array must be created dynamic 
                      'order_qty'         => $get_material_data[$key1]->order_qty,
                      'quantity'          => $get_material_data[$key1]->quantity,
                      'pending_qty'       => $get_material_data[$key1]->pending_qty,
                      'material_name'     => $get_material_data[$key1]->material_name,
                      'material_code'     => $get_material_data[$key1]->material_code,

                      );
			     } 
				 $return_data1[$key]['details'] = $fields;
		    $fields=array();
		    }                                                                
		  } 
	    } 
		 
		$login_user = DB::table('tbl_user')
		   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		   ->where('tbl_user.id', '=', $user_id)
		   ->get()->first();			  
		 		
		  return view('Purchase_Transaction.purchase_order_view',compact('get_data','get_data_details','login_user','return_data1','login_details','order_type','purchase_order'));
		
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
	 public function order_get_supplier_tinss($id)
	 {
		 $supplier_tin = DB::table('tbl_supplier')
			  ->leftJoin('tbl_payment_term', 'tbl_supplier.payment_term', '=', 'tbl_payment_term.id')
			  ->select('tbl_supplier.tin_number','tbl_supplier.payment_term as payment_term_id', 'tbl_payment_term.payment_term','tbl_payment_term.payment_code')
			  ->where('tbl_supplier.id', '=', $id)
			  ->where('tbl_supplier.status', '=', 'active')
			  ->first();
			 
		echo $supplier_tin->tin_number.'-'.$supplier_tin->payment_term_id.'-'.$supplier_tin->payment_term.'-'.$supplier_tin->payment_code;
		exit; 
	
        
	    //return response()->json($get_data);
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
	 
	 public function purchase_export_pdf1($id)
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
		 ->select('tbl_company.*','tbl_purchase_order_header.id as purhase_id', 'tbl_country.country_name','tbl_currency_type.currency_name','tbl_company_type.company_type_name','tbl_company_type.company_type_code','tbl_city.city_name','tbl_city.city_code','tbl_currency_type.currency_code','tbl_country.country_code','tbl_customer.tin_no')->where('tbl_purchase_order_header.id',$id)
		 ->first();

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
		//   dd($get_data);
		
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
		  
		  return redirect(route('purchase_order_list'))->with('successMessage','Your Purchased Order Closed ');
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

	 DB::beginTransaction();
	 try{

		 $get_data = DB::table('tbl_purchase_order_header')
		 ->where('tbl_purchase_order_header.id', '=', $id)
		 ->update([  'status'         => '8',
					 'approved_date'  => $current,
					 'approved_by'    => $user_id 
				 ]);  

				 $current_show = Carbon::now();

				 $year = $current_show->year;
				 $monthName = strtolower($current_show->monthName);
				 $month = $current_show->month;
				 $day = $current_show->day;
			 //dd($year,$monthName,$day,$month);

				 $check_budget = DB::table('tbl_purchase_order_header')
				 ->select('tbl_purchase_order_header.id','tbl_purchase_order_header.total_invoice_value','tbl_purchase_order_header.cost_center_id')
				 ->where('tbl_purchase_order_header.id', '=', $id)->first();
				  

				 $check_start_end_date = DB::table('tbl_budget_allocation')
					 ->select('tbl_budget_allocation.id', 'tbl_budget_allocation.financial_year_id', 'tbl_financial_year.start_date', 'tbl_financial_year.end_date','tbl_budget_allocation.status')
					 ->leftJoin('tbl_financial_year', 'tbl_budget_allocation.financial_year_id', '=', 'tbl_financial_year.id')
					 ->where('tbl_budget_allocation.cost_center_id', '=', $check_budget->cost_center_id)
					 ->first();  
					  
					 //dd($check_start_end_date);
					 $current_date = Carbon::now();
				 if ($check_start_end_date !== null) { 
					 if ($check_start_end_date->status == 'active'){
					 if ($current_date->between($check_start_end_date->start_date, $check_start_end_date->end_date)) {

						 $check_details = DB::table('tbl_budget_allocation_detail')
						 ->select('tbl_budget_allocation_detail.'. $monthName)
						 //->where('tbl_budget_allocation_detail.' . $monthName, '=', $monthName) // Assuming 4629 is the value you want to match
						 ->where('tbl_budget_allocation_detail.header_id', '=', $check_start_end_date->id)
						 ->first();
						 $check_budget_order = DB::table('tbl_budget_check_purchase_order')
						 ->select('tbl_budget_check_purchase_order.*')
						 ->where('tbl_budget_check_purchase_order.cost_center_id', '=', $check_budget->cost_center_id)
						 ->where('tbl_budget_check_purchase_order.month', '=', $monthName)
						 ->where('tbl_budget_check_purchase_order.year', '=', $year)
						 ->first();
						 if ($check_budget_order !== null) { 
							 if(($check_budget_order->available_budget) >= ($check_budget->total_invoice_value)){
								 //dd($check_budget_order->available_budget, $check_budget->total_invoice_value);
								 $avilable_budget =($check_budget_order->available_budget) - ($check_budget->total_invoice_value);
								 $consumed_budget =($check_budget_order->consumed_budget) + ($check_budget->total_invoice_value);
								 $data3=array( 							 
									 'month'                    =>  $monthName,
									 'year'                     =>  $year,			   
									 'cost_center_id'           =>  $check_budget->cost_center_id,
									 'available_budget'         =>  $avilable_budget,
									 'total_budget'             =>  $check_details->$monthName,
									 'consumed_budget'          =>  $consumed_budget,
									 'updated_at'                =>  $current,										 
									);
								   // dd($data3);
							   DB::table('tbl_budget_check_purchase_order')->where('id',$check_budget_order->id)->update($data3);
							   DB::commit();
							   return redirect(route('purchase_order_list'))->with('successMessage','Purchase Order Approved Successfully');
							 }else{
								 DB::rollback(); 
								 return redirect(route('purchase_order_list'))->with('alertMessage','You have not enough budget, You only have this much budget  ' . $check_details->$monthName .' ');
							 }
						 }else{  
							 
							 if(($check_details->$monthName) >= ($check_budget->total_invoice_value)){
								 //dd( $check_budget->total_invoice_value);
								 $avilable_budget =($check_details->$monthName) - ($check_budget->total_invoice_value);
								 $data3=array( 							 
									 'month'                    =>  $monthName,
									 'year'                     =>  $year,			   
									 'cost_center_id'           =>  $check_budget->cost_center_id,
									 'available_budget'         =>  $avilable_budget,
									 'total_budget'             =>  $check_details->$monthName,
									 'consumed_budget'          =>  $check_budget->total_invoice_value,
									 'created_at'               =>  $current, 									   
									);
								   // dd($data3);
							   DB::table('tbl_budget_check_purchase_order')->insertGetId($data3);
							   DB::commit();
							   return redirect(route('purchase_order_list'))->with('successMessage','Purchase Order Approved Successfully');
							 }else{
								 DB::rollback(); 
								 return redirect(route('purchase_order_list'))->with('alertMessage','You have not enough budget, You only have this much budget  ' . $check_details->$monthName .' ');									 
							 }
						 } 						 	 
					 } else {	
						DB::rollback(); 						 
					  return redirect(route('purchase_order_list'))->with('alertMessage','Financial Year is not valid date');
					 }

				 } else {
					 //inactive
					 DB::commit();
					 return redirect(route('purchase_order_list'))->with('successMessage','Purchase Order Approved Successfully');					 
				 } 	


				 } else {
					 DB::rollback(); 
					 return redirect(route('purchase_order_list'))->with('alertMessage','The budget has not been released yet');						 
				 } 	
				 
			 }catch (\Exception $exception) {
				dd($exception);

					  DB::rollback(); 
					  return redirect(route('purchase_order_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");		

			 }catch (\Throwable $exception) {
				dd($exception);
  
				 DB::rollback();
				return redirect(route('purchase_order_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.", $this->unauthorized); 
			 }
			  
   	} 
			
	  
	 public function cancel_p_orders(Request $request)
		{
	
		   $current = Carbon::now()->format('Y-m-d H:i:s'); 
		  $user_id=Session::get('user_id');	
		  DB::table('tbl_purchase_order_header')
		   ->where('id', $request->route_id)
		   ->update([
					 'status'       		 => '9',
				     'cancel_by'    		 => $user_id,
				     'cancel_date'  		 => $current,
					 'rejected_reason'       => $request->reason_name
				   ]);
			return redirect(route('purchase_order_list'))->with('successMessage','Status 
			Rejected Successfully');
			
		}



		//RFQ

		public function purchase_quatation_data($quatation_id)
		{
		
		 $employee = DB::table('tbl_purchase_quatation_header')
		 ->leftjoin('tbl_supplier', 'tbl_purchase_quatation_header.supplier_id', '=', 'tbl_supplier.id')
		 ->leftjoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
		 ->leftjoin('tbl_warehouse', 'tbl_purchase_quatation_header.warehouse_id', '=', 'tbl_warehouse.id')
		 ->leftjoin('tbl_cost_center', 'tbl_purchase_quatation_header.cost_center', '=', 'tbl_cost_center.id')

		 ->where('tbl_purchase_quatation_header.id', $quatation_id)
		 ->select('tbl_purchase_quatation_header.cost_center','tbl_purchase_quatation_header.requisition_date','tbl_purchase_quatation_header.purchase_quatation_date','tbl_supplier_type.supplier_type_name','tbl_supplier_type.id as order_type_id','tbl_supplier.supplier_code','tbl_supplier.supplier_name','tbl_supplier.id as suppier_id','tbl_purchase_quatation_header.warehouse_id as ware_id','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_cost_center.cost_center_code','tbl_cost_center.cost_center_name')
		 ->first();
		
	 if ($employee) {
		 return response()->json(['requisition_date' => $employee->requisition_date, 'purchase_quatation_date' => $employee->purchase_quatation_date,'supplier_type_name' => $employee->supplier_type_name,'order_type_id' => $employee->order_type_id,'supplier_code' => $employee->supplier_code,'supplier_name' => $employee->supplier_name,'suppier_id' => $employee->suppier_id,'ware_id' => $employee->ware_id,'warehouse_code' => $employee->warehouse_code,'warehouse_name' => $employee->warehouse_name,'cost_center_code' => $employee->cost_center_code,'cost_center_name' => $employee->cost_center_name,'cost_center' => $employee->cost_center]);
	 } else {
		 return response()->json(['error' => 'Employee not found'], 404);
		} 
		   
   }
	
	public function get_rfq_details_basedon_rfq($id,$refrence)
	 {
     
		 $get_details=DB::table('tbl_purchase_quatation_details')
		        ->select('tbl_purchase_quatation_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')
				->leftjoin('tbl_material_master','tbl_purchase_quatation_details.material_id','=','tbl_material_master.id')
				->leftjoin('tbl_unit_of_measurement','tbl_purchase_quatation_details.uom','=','tbl_unit_of_measurement.id')
				->where('tbl_purchase_quatation_details.header_id',$id)
				->get();
 
		 $get_data=DB::table('tbl_purchase_quatation_header')
				->select('tbl_purchase_quatation_header.*','tbl_currency_type.currency_notation')
				->leftJoin('tbl_currency_type', 'tbl_purchase_quatation_header.currency_id', '=', 'tbl_currency_type.id')
                ->where('tbl_purchase_quatation_header.id',$id)
				->first();
			 
				$html = "";

				$html.=" <table class='table table-bordered'>
						<thead>
						<tr>
							<th id='mt'>Material Name</th>
							<th>UOM</th>
							<th>PR Qty</th>
							<th>Unit Price</th>
							<th>Lead Time</th>
							<th>Total</th>
							
						</tr>
						</thead>
						<tbody>";
							 

				foreach ($get_details as $key => $details) {
					$html .= "<tr>
								<td style='text-align: left;'>
									<input class='form-control get_materials' type='hidden' id='get_materials_".$key."' name='material_names[]' value='".$details->material_id."' >
									<label >".$details->material_code . '-' . $details->material_name."</label>
								</td>
								<td style='text-align: left;'>
									<input class='form-control get_uoms' type='hidden' id='uoms_".$key."' name='uoms[]' value='".$details->uom."' >
									<label >".$details->unit_notation."</label>
								</td> 
								<td style='text-align: right;'><input class='form-control pr_qty_id' style='text-align: right;' type='hidden' id='pr_qty_id_".$key."' name='pr_qty_name[]' value='".$details->pr_qty."' readonly>
								<input class='form-control base_qty_name' style='text-align: right;' type='hidden' id='base_qty_name_".$key."' name='base_qty_name[]' value='".$details->base_qty."' readonly>
								
								<label >".$details->pr_qty."</label></td>
								<td style='text-align: right;'><input class='form-control unite_price_id' type='hidden' id='unite_price_id_".$key."' name='unite_price_name[]' value='".$details->unite_price."' readonly>
								<label >".number_format($details->unite_price, 2)."</label></td>
								<td><input class='form-control lead_time_id' type='hidden' id='lead_time_id_".$key."' name='lead_time_name[]' value='". $details->lead_time."' readonly>
								<label >".date("d-m-Y", strtotime($details->lead_time))."</label></td>
								<td style='text-align: right;'><input class='form-control total_id' type='hidden' id='total_id_".$key."' name='total_name[]' value='".$details->total."' readonly>
								<label >".number_format($details->total, 2)."</label>
								 
			                  </td>
							</tr>";
				}
                     $html.="</body> </table>";

				$space ='';
				$html .= "<table class='table table-bordered float-right' style='width: 30%;'>
					<tr> 
					<input class='form-control' type='hidden' id='p_rquisition_no1' name='p_rquisition_no1' value='".$get_data->purchase_requisition_number."' >
						<input value='".$get_data->total_gross."' id='gross_amount_totalis' type='hidden' name='gross_amount_totalis' class='form-control '>
						<input value='".$get_data->total_vat."' id='vat_amount_totalis' type='hidden' name='vat_amount_totalis' class='form-control '>
						<input value='".$get_data->excise_total."' id='excise_totalis' type='hidden' name='excise_totalis' class='form-control '>
						<input value='".$get_data->total_invoice_value."' id='invoice_amount_totalis' type='hidden' name='invoice_amount_totalis' class='form-control '>

						<th class='bg-faded' style='text-align: left; background-color: #dfe2e8;'>Basic Amount: {$space}({$get_data->currency_notation})</th>
						<td style='text-align: right;'>".number_format($get_data->total_gross, 2)."</td>
					</tr>

					<tr>
						<th class='bg-faded' style='text-align: left; background-color: #dfe2e8;'>VAT Amount: {$space}({$get_data->currency_notation})</th>
						<td style='text-align: right;'>".number_format($get_data->total_vat, 2)."</td>
					</tr>

					<tr>
						<th class='bg-faded' style='text-align: left; background-color: #dfe2e8;'>Excise: {$space}({$get_data->currency_notation})</th>
						<td style='text-align: right;'>".number_format($get_data->excise_total, 2)."</td>
					</tr>

					<tr> 
						<th class='bg-faded' style='text-align: left; background-color: #dfe2e8;'>Order Value: {$space}({$get_data->currency_notation})</th>
						<td style='text-align: right;'>".number_format($get_data->total_invoice_value, 2)."</td>
					</tr>
				</table>";
  
				 return response()->json(['html' => $html]);
	 }
}