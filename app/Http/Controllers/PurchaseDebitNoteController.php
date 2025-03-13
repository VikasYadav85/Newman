<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseModel;
use App\Models\SupplierModel;
use App\Models\RouteModel; 
use App\Models\UserModel;
use App\Models\PurchaseReturnModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\ReasonTypeModel;
use App\Models\RouteDeliveryModel;
use Carbon\Carbon;
use App\Models\GoodReceiptNoteModel; 
use App\Models\SupplierTypeModel; 
use App\Models\LoginDetailsModels;
use App\Models\PurchaseDebitNoteModel;
use App\Models\PurchaseOutstandingModel;
use Illuminate\Support\Facades\DB;
use App\Exports\PurchaseDebitNoteExport;
use App\Exports\PurchaseGoodReceiptNoteExportPdf;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Session;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class PurchaseDebitNoteController extends Controller
{
   public function list(Request $request)
    {
			$role=login_role_info();
			
			if($role->is_route_access==1)
			{
				$distributor_id=CustomerModel::where('status','=','active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get();
			}
			else{
				$distributor_id=CustomerModel::where('status','=','active')->OrderByDesc('id')->where('customer_type','=',2)->get();
			} 
			$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

			return view('Purchase_Transaction.purchase_debit_note_list',compact('distributor_id','supliertype'));
    }
	
	public function purchase_debit_note_list_ajax(Request $request)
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
				
			if($request->order_type!='')
			{
				$where .= "AND riheader.order_type = '".$request->order_type."'"; 
			}
		   
			if($role->is_route_access==1)
			{ 
				$where .= "AND riheader.distributor_id in(".$role->distributor_id.")";
			}
			$get_data = DB::select("SELECT riheader.*, 
				supplier.supplier_code,supplier.supplier_name,
				currency.currency_notation,header.purchase_return_code,
				customer.customer_code,customer.customer_name,
				warehouse_id.warehouse_code,warehouse_id.warehouse_name
				
				FROM tbl_purchase_debit_note_header as riheader	
				LEFT JOIN tbl_purchase_return_header as header on riheader.purchase_order_id=header.id			
				LEFT JOIN tbl_supplier as supplier on riheader.supplier_id=supplier.id
				LEFT JOIN tbl_customer as customer on riheader.distributor_id=customer.id
				LEFT JOIN tbl_warehouse as warehouse_id on riheader.warehouse_id=warehouse_id.id
				LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
				WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC");
			
		$debit=array();
		  foreach($get_data as $key=>$get_filter){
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

				$debit[$key]['debit_note_code']=$get_filter->debit_note_code;
				$debit[$key]['date']=date('d M Y H:i A',strtotime($get_filter->created_at));
				$debit[$key]['order_type']=$order_type; 
				$debit[$key]['warehouse_name']    = $get_filter->warehouse_code .'-'.$get_filter->warehouse_name;
				$debit[$key]['total_grn_value'] =   $get_filter->currency_notation .' '.  number_format($get_filter->total_grn_value,2) ;
				$debit[$key]['purchase_return_code'] = $get_filter->purchase_return_code ; 
				$debit[$key]['id'] = $get_filter->id ; 
		}
			
	  return Datatables::of($debit)
	    ->addColumn('action', function ($debit) {
		 $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="purchase_debit_note_view/' .$debit['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="purchase_debit_note_export/' .$debit['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="purchase_debit_note_pdf/'.$debit['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
		 return $edit_button;
	 })
	 ->rawColumns(['action'])
	 ->make(true);
		 			 
    	}
    }
	   
    public function add()
	 {    
		$details = new LoginDetailsModels;
		$login_details=$details->login_details();
		$warehouse=explode(",",$login_details['warehouse_id']);
		$route=explode(",",$login_details['route_id']);
		
		 $distributor_id=DB::table('tbl_customer')
			->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
			->where('status','=','active')->where('customer_type','=',2)
			->orderBy('id','desc')
			->get();

		 $user_id=Session::get('user_id');	  
		 $result = DB::table('tbl_purchase_debit_note_header')
		   ->select('tbl_purchase_debit_note_header.*')->get()->sortByDesc('id')->first();
        
		 $supplier =SupplierModel ::all()->sortByDesc('id')->where('supplier_type_id', '!=', 1)->where('status', '=', 'active');
		 $supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

		 $supplier_manufacturer =DB::table('tbl_supplier')
			->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
			->where('supplier_type_id', 1)
			->where('status', '=', 'active')
			->get()->first();
	 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->debit_note_code;
		  } 
		else
		  {
			$getcode = $result->debit_note_code; 
			$last_code = ++$getcode; 
		  }
    
		 $material_master = DB::table('tbl_material_master')
			 ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			 ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
		     ->get()->all();
			 
		 $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  			
		 $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
	
		 $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first(); 

		   return view('Purchase_Transaction.purchase_debit_note',compact('last_code','material_master','material_category','material','login_user','supplier','distributor_id','login_details','supplier_manufacturer','supliertype'));
	    }
	 
	 public function get_supplier_debit_note($id)
	  {
            $supplier_name = SupplierModel::activeWithType($id)->get();
			 
            if($supplier_name)
			 {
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

  public function get_order_number($id,$flag)
    { 
		if($flag=='supplier')
		  {
                
			$get_data1 =DB::table('tbl_purchase_return_header')
				->leftJoin('tbl_supplier', 'tbl_purchase_return_header.supplier_id', '=', 'tbl_supplier.id')
				->select('tbl_purchase_return_header.purchase_return_code','tbl_purchase_return_header.id','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
				->where('tbl_purchase_return_header.supplier_id', '=', $id)
				// ->where('tbl_purchase_return_header.order_type', '=', 2)
				->where('tbl_purchase_return_header.is_deliver', '=', '0') 
				->where('tbl_purchase_return_header.status', '=', 'Approved') 
				->orderBy('tbl_purchase_return_header.purchase_return_code', 'desc')
				->get()->all();
		 
             ?>   
		       <option  value=""> </option>
		     <?php
			foreach($get_data1 as $order_name)
			 {
				?>
				  <option  value="<?php echo $order_name->id ?>"  ><?php echo $order_name->purchase_return_code .' ('. $order_name->supplier_code.' - '. $order_name->supplier_name ?> )</option>	
				<?php	 	
			 } 
		}
       else
		{ 
			
			$get_data1 =DB::table('tbl_purchase_return_header')
				->leftJoin('tbl_customer', 'tbl_purchase_return_header.customer_id', '=', 'tbl_customer.id')
				->select('tbl_purchase_return_header.purchase_return_code','tbl_purchase_return_header.id',
				'tbl_customer.customer_name','tbl_customer.customer_code')
				->where('tbl_purchase_return_header.supplier_id', '=', $id)
				->where('tbl_purchase_return_header.order_type', '=', 1)   
				->where('tbl_purchase_return_header.is_deliver', '=', '0') 
				->where('tbl_purchase_return_header.status', '=', 'Approved') 
				->orderBy('tbl_purchase_return_header.purchase_return_code', 'desc')
				->get()->all();
          
			?>   
			  <option  value=""> </option>
			<?php
			foreach($get_data1 as $order_name)
			 {
				?>
				  <option  value="<?php echo $order_name->id ?>"  ><?php echo $order_name->purchase_return_code .' ('. $order_name->customer_code.' - '. $order_name->customer_name ?> )</option>	
				<?php	 	
			 } 
		}	 
	 }
	  
	public function get_order_number_details($id,$order,$flag )
	 {
		    $details = new LoginDetailsModels;
			$login_details=$details->login_details();
			$warehouse=explode(",",$login_details['warehouse_id']);
			$route=explode(",",$login_details['route_id']);

		if($flag==1)
		 {
			$order_name =DB::table('tbl_purchase_return_header')
				->leftJoin('tbl_customer', 'tbl_purchase_return_header.customer_id', '=', 'tbl_customer.id')
				->select('tbl_purchase_return_header.purchase_return_code','tbl_purchase_return_header.id','tbl_customer.customer_name','tbl_customer.customer_code')
				->where('tbl_purchase_return_header.supplier_id', '=', $id)
				// ->where('tbl_purchase_return_header.order_type','=',1)
				->where('tbl_purchase_return_header.is_deliver', '=', '0') 
				->where('tbl_purchase_return_header.status', '=', 'Approved') 
				->get()->all(); 
 
		 }
		else
		 { 
			$order_name =DB::table('tbl_purchase_return_header')
			->leftJoin('tbl_supplier', 'tbl_purchase_return_header.supplier_id', '=', 'tbl_supplier.id')
			->select('tbl_purchase_return_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code')
			->where('tbl_purchase_return_header.supplier_id','=',$id)
			// ->where('tbl_purchase_return_header.order_type','=',2) 
			->where('tbl_purchase_return_header.is_deliver', '=', '0') 
			->where('tbl_purchase_return_header.status', '=', 'Approved')
			->get()->all();	
	     } 	
	        $get_data =DB::table('tbl_temp_grn_header')		
				->select('tbl_temp_grn_header.*','tbl_temp_grn_header.net_total_amount as excise_total')
				->where('tbl_temp_grn_header.purchase_order_id', '=',$order)
				->get()->sortByDesc('id')->first();
			
		if($get_data!='')
		 {
		    $get_data_details =DB::table('tbl_temp_grn_details')	  
			   ->leftJoin('tbl_material_master', 'tbl_temp_grn_details.material_id', '=', 'tbl_material_master.id')
			   ->leftJoin('tbl_unit_of_measurement', 'tbl_temp_grn_details.uom', '=', 'tbl_unit_of_measurement.id')
			   ->select('tbl_temp_grn_details.*','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_material_master.vat as material_vat','tbl_material_master.excise as material_excise')->where('tbl_temp_grn_details.header_id','=', $get_data->id)->get()->all();
		 }

		if($get_data=='')
		 { 
			$get_data =DB::table('tbl_purchase_return_header')		
				->select('tbl_purchase_return_header.*')
				->where('tbl_purchase_return_header.id', '=',$order)
				->get()->first();
		
			$get_data_details =DB::table('tbl_purchase_return_detail')	  
				->leftJoin('tbl_material_master', 'tbl_purchase_return_detail.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_return_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_purchase_return_detail.*','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation','tbl_material_master.vat as material_vat',
				'tbl_material_master.excise as material_excise')->where('tbl_purchase_return_detail.header_id','=', $order)
				->get()->all(); 
		 }
		 
		  $user_id=Session::get('user_id');
		  $result = DB::table('tbl_purchase_debit_note_header')
		     ->select('tbl_purchase_debit_note_header.*')->get()->sortByDesc('id')->first();
			 
	     if($result=='')
		  {
			  $getcode = ManageCodeModel::where('id', 1)->first();
			  $last_code = $getcode->debit_note_code;
		  } 
		else
		  {
			  $getcode = $result->debit_note_code; 
			  $last_code = ++$getcode; 
		  } 
		      $supplier= SupplierModel ::all()->sortByDesc('id')->where('supplier_type_id', '!=', 1)->where('status', '=', 'active');
			  $supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
           
		      $supplier_manufacturer =DB::table('tbl_supplier')
					->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
					->where('supplier_type_id', 1)
					->where('status', '=', 'active')
					->get()->first(); 
		
		      $distributor_id=DB::table('tbl_customer')
					->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
					->where('status','=','active')->where('customer_type','=',2)
					->get();
			 
			  $reason =ReasonTypeModel::all()->sortByDesc('id');
			  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
			  $login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
					->where('tbl_user.id', '=', $user_id)
					->get()->first();
		 
			return view('Purchase_Transaction.purchase_debit_note',compact('last_code','material','login_user','get_data','get_data_details','order_name','supplier','distributor_id','login_details','reason','supplier_manufacturer','supliertype'));
	  }
		
  public function get_material()
	{ 
		$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');	
			?>
		    	<option  value="">     </option>
			<?php
			foreach($material as $material_name)
			 {
				?>
				   <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
				<?php		
			 }	 	 	
	}
		   
  public function get_material_detailsUom1($id,$row)
	 {
		 $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		 t1.alt_uom) WHERE t1.`id`='.$id.'');				
		 $get_material_price=MaterialMasterModel::find($id);				
		 $alt_unit_price = explode(",",$get_material_price->alt_unit_price);				
		 	
		 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id); 
		 foreach($material_master as $key=>$data)
		   {				
			 ?>
			    <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
			  <?php				 
		   }
	 }

  public function get_material_price($id,$val)
	 {	 
		 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	     
		 $alt_uom = explode(",",$material->alt_uom);				   
		 $key = array_search($id, $alt_uom);				   
		 $alt_unit_price = explode(",",$material->alt_unit_price);
		 
		 echo $alt_unit_price[$key]; 
	 }

   public function view($id)
       {   	
			$get_data =DB::table('tbl_purchase_debit_note_header')				
				->leftJoin('tbl_supplier', 'tbl_purchase_debit_note_header.supplier_id', '=', 'tbl_supplier.id')
				->leftJoin('tbl_purchase_return_header as header', 'tbl_purchase_debit_note_header.purchase_order_id', '=', 'header.id')
				->leftJoin('tbl_customer', 'tbl_purchase_debit_note_header.distributor_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_warehouse', 'tbl_purchase_debit_note_header.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_currency_type', 'tbl_purchase_debit_note_header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_user', 'tbl_purchase_debit_note_header.created_user', '=', 'tbl_user.id')
				->select('tbl_purchase_debit_note_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_customer.customer_code','tbl_customer.customer_name','tbl_warehouse.warehouse_code','tbl_customer.customer_name','tbl_warehouse.warehouse_name',
				'tbl_currency_type.currency_notation','tbl_user.first_name','header.purchase_return_code')->where('tbl_purchase_debit_note_header.id', '=',$id)->get()->first();
				$order_type='';

			if(!is_object($get_data))
			 {
				 return redirect(route('purchase_debit_note_list'))->with('successMessage', "No Record Found");
			 }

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

			$get_data_details =DB::table('tbl_purchase_debit_note_details') 
				->leftJoin('tbl_material_master', 'tbl_purchase_debit_note_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_debit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
				->leftJoin('tbl_reason_type', 'tbl_purchase_debit_note_details.resion_id', '=', 'tbl_reason_type.id')
				->select('tbl_purchase_debit_note_details.*','tbl_material_master.material_code','tbl_material_master.material_name',
				'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')
				->where('tbl_purchase_debit_note_details.header_id', '=', $id)->get()->all();		  
		
			return view('Purchase_Transaction.purchase_debit_note_view',compact('get_data','get_data_details','order_type')); 
	    }
		
    public function save(Request $request)
	 {
		 
		$get_cust =DB::table('tbl_purchase_return_header')
			->leftJoin('tbl_supplier', 'tbl_purchase_return_header.supplier_id', '=', 'tbl_supplier.id')		
			->select('tbl_purchase_return_header.*','tbl_purchase_return_header.id','tbl_purchase_return_header.supplier_id','tbl_purchase_return_header.delevary_date','tbl_purchase_return_header.pu_return_date','tbl_purchase_return_header.currency_id','tbl_purchase_return_header.purchase_return_code','tbl_purchase_return_header.customer_id','tbl_purchase_return_header.warehouse_id','tbl_purchase_return_header.supplier_id','tbl_purchase_return_header.remark') 
			->where('tbl_purchase_return_header.is_deliver', '=', '0') 
			->where('tbl_purchase_return_header.status', '=', 'Approved')
			->where('tbl_purchase_return_header.id', '=', $request->purchase_return_code)
			->get()->first();	
    	 	    
		$current = Carbon::now();
		$user_id=Session::get('user_id'); 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_user.company_id','tbl_company.menu_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first(); 

		$due_date=null;   
			 
		   DB::beginTransaction();
		      try{   
					$data3=array
					(
						'order_type'                  => $request->order_type,
						'debit_note_code'             => $request->debit_note_code,
						'currency_id'                 => $login_user->currency_id,
						'purchase_order_id'           => $request->purchase_return_code,
						'remark'                      => $get_cust->remark,
						'distributor_id'              => $get_cust->customer_id,
						'warehouse_id'                => $get_cust->warehouse_id,
						'pu_return_date'              => $get_cust->pu_return_date,
						'delivery_date'               => $get_cust->delevary_date, 
						'supplier_id'                 => $get_cust->supplier_id,
						'total_gross'                 => $get_cust->total_gross,
						// 'net_total_amount'         => $get_cust->total_order_value,
						'total_excise'                => $get_cust->total_excise,
						'total_vat'                   => $get_cust->total_vat,
						// 'tin_no'                   => $get_cust->tin_no,
						'total_discount'              => $get_cust->total_discount,
						'total_grn_value'             => $get_cust->total_order_value,
						'created_at'                  => $current,
						'created_user'                => $user_id,
						'company_id'                  => $user_id, 
				 );
			  
			  $header_id=DB::table('tbl_purchase_debit_note_header')->insertGetID($data3);
			 
			 	$pending=0;
                $is_pending=0;				
			     foreach($request['material_name1'] as $key => $n)
				   {
				      $pending=$request->hquantity1[$key ]-$request->quantity1[$key ]; 
						 $data2=array(
								'material_id'   => $request->material_name1[$key ],
								'header_id'     => $header_id,
								'uom'           => $request->uom1[$key ],
								'unite_price'   => $request->price1[$key ],
								'gross_total'   => $request->gross1[$key ],
								'excise_amount' => $request->excise11[$key ],
								'vat'           => $request->vat111[$key ],
								'total'         => $request->total1[$key ],
								'quantity'      => $request->quantity1[$key ],
								'base_qty'      => $request->opacking_size[$key ], 
								'created_at'    => $current,
						 );
						  
						DB::table('tbl_purchase_debit_note_details')->insert($data2);
						  
				   }
                  
			    /* IF RECIEVE ALL PURCHASE QTY THEN REMOVING LOG AND UPDATE PURCHASE ORDER	 */  
			  	if($is_pending==0)
				 {
					 DB::table('tbl_purchase_return_header')
		              ->where('id', $request->purchase_return_code)
		              ->update(['is_deliver' => '1']);
					  
					  $grn=DB::table('tbl_temp_grn_header')
		                 ->where('purchase_order_id', $request->purchase_return_code)->get()->all();  
					 
					 /* DELTING GRN DETAILS */
					   foreach($grn as $grn)
						{
							DB::table('tbl_temp_grn_details')
							->where('header_id', $grn->id)
							->delete();
					  	}  
					 /* DELETING GRN HEADER */
					   DB::table('tbl_temp_grn_header')
		                ->where('purchase_order_id', $request->purchase_return_code)
		                ->delete();
                 }	
				
			  // Stock movment warehouse
					if($request->order_type==1)
					  {   

						 /*  foreach($get_cust_details as $key=> $details)
					  {  */
						$stock = DB::table('tbl_warehouse_stock')
							->where('tbl_warehouse_stock.warehouse_id','=',$get_cust->warehouse_id)
							->where('tbl_warehouse_stock.material_id','=',$request->material_name1[$key ])
							->get()->all(); 
				 
							$count=count($stock);
						if($count>0)
							{
							if($stock[0]->qty >= $request->opacking_size[$key ])
							{ 
									// increamenting from 2nd warehouse
										$query = DB::table('tbl_warehouse_stock')
										->where('warehouse_id', $get_cust->warehouse_id)
										->where('material_id','=',$request->material_name1[$key ]);
										$query->decrement('qty',$request->opacking_size[$key ]); 
							}
							else
							{
									DB::rollback();
									return redirect(route('purchase_debit_note_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
									// break;
							} 
							}
					
					   }
					 else  
					  {
					   // stock operation
					 /*  foreach($get_data_details as $key=> $details)
					  {  */
						$stock = DB::table('tbl_warehouse_stock')
						->where('tbl_warehouse_stock.warehouse_id','=',$get_cust->warehouse_id)
						->where('tbl_warehouse_stock.material_id','=',$request->material_name1[$key ])
						->get()->all();
					
					   $count=count($stock);
					   if($count>0)
						 {
						  if($stock[0]->qty >= $request->opacking_size[$key ])
						   { 
						 // increamenting from 2nd warehouse
							   $query = DB::table('tbl_warehouse_stock')
								  ->where('warehouse_id', $get_cust->warehouse_id)
								  ->where('material_id','=',$request->material_name1[$key ]);
								  $query->decrement('qty',$request->opacking_size[$key ]); 
						   }
						  else
						   {
							   DB::rollback();
							   return redirect(route('purchase_debit_note_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
							  // break;  
						   } 
					 /*  } */
						}
					   }
						/*  } */
						 // end stock movment warehouse 
			$current_now=Carbon::now();
			$financial_year = financial_year();
			
			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
		
			if($financial_dates){  
				   //finance data store in explode  Company_wise_menu()
					$finace = explode(',', $login_user->menu_id);  
			
					//finance junral entry data store 

		  if(in_array("22", $finace))
		    {   
				$material_gl = DB::table('tbl_gl_master')
					->leftJoin('tbl_supplier','tbl_gl_master.supplier_gl','=', 'tbl_supplier.id')
					->select('tbl_gl_master.id','tbl_gl_master.supplier_gl') 
					->where('supplier_gl','=', $get_cust->supplier_id)
					->first();
				  
			 if($material_gl!='')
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
				$total_vat_gross_amount = 0 ;
				$total_vat_gross_amount = $get_cust->total_gross + $get_cust->total_vat ;
				$total_debit 	= 0;
				$total_credit 	= 0;
 
				//finance tbl j entery insert   
				$data6=array(
					'journal_code'       =>  $last_codess,
					'journal_date'       =>  $j_e_date,
					'remark'			 =>  $get_cust->remark,
					'currency'           =>  $login_user->currency_id,
					'company_id'         =>  $login_user->company_id, 
					'total_dr'       	 =>  $total_vat_gross_amount, 
					'total_cr'           =>  $get_cust->total_order_value,
					'created_at'         =>  $current,
					'entered_by'         =>  $user_id,
					'approved_by'        =>  $user_id, 
					'approved_date'		 =>  $j_e_date,
					'status'		     =>	'approved',
					'transaction_code'   =>  $request->debit_note_code,
					'transaction_id'	 =>	 $header_id,
					'transaction_source' =>	 'Purchase Return Delivery Note',
					'created_user'       =>  $user_id,

				);
 
				$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
 
				//updated in credit tbl 
				DB::table('tbl_purchase_debit_note_header')
				->where('id',$header_id)  
				->update(['jv_id'		  => $header,
				'journal_entry_code'       =>  $last_codess,
				'journal_entry_date'       =>   $j_e_date]); 
 
				if($get_cust->total_gross>0)
				 {
					$data7=array(
						'header_id'   	 	=>  $header, 
						'gl_id'		 	 	=>  196,
						'credit' 		 	=>  $get_cust->total_gross,
						'created_at'      	=>  $current, 
						'cost_center_id' 	=> 	null,
						'is_approve'  	    => 	'1',
						'post_reference'  	=> 	$request->debit_note_code .'/'. $j_e_date .'/'. 'Purchase Return Delivery Note', 
					); 
					  DB::table('tbl_journal_entry_details')->insert($data7);
					  $total_debit += $get_cust->total_gross; 
			     }
				

				if($get_cust->total_vat>0)
				 {
					$data7=array( 
						'header_id'   	 	=>  $header, 
						'gl_id'		 	 	=>  45,
						'credit' 		 	=>  $get_cust->total_vat,
						'created_at'      	=>  $current, 
						'cost_center_id' 	=> 	null,
						'is_approve'  	    => 	'1',
						'post_reference'  	=> 	$request->debit_note_code .'/'. $j_e_date .'/'. 'Purchase Return Delivery Note', 
					);  
					  DB::table('tbl_journal_entry_details')->insert($data7);
					  $total_debit += $get_cust->total_vat; 
			     }
				

				if($get_cust->total_order_value>0)
				 {

						$data8=array(
						'header_id'        => $header, 
						'gl_id'		       => $material_gl->id,
						'debit'            => $get_cust->total_order_value,
						'created_at'       => $current, 
						'cost_center_id'   => null,
						'is_approve'       => '1',
						'post_reference'   => $request->debit_note_code .'/'. $j_e_date .'/'. 'Purchase Return Delivery Note',
						);  
						  DB::table('tbl_journal_entry_details')->insert($data8); 
						  $total_credit += $get_cust->total_order_value; 
				 }
         
				if((int)$total_debit != (int)$total_credit)
				 {
                    DB::rollback();
					return redirect(route('purchase_debit_note_list'))->with('alertMessage','Return Delivery Note not saved because Debit and Credit value is not same!');
                 }
				else
				 {
                 	DB::commit();
					return redirect(route('purchase_debit_note_list'))->with('successMessage',$request->debit_note_code.' '.'Return Delivery Note Saved Successfully');
                 }
             }
			else
			 {
				 DB::rollback();
				 return redirect(route('purchase_debit_note_list'))->with('alertMessage',"Oops!!!, Supplier doesn't have GL.");
			 }  
         }
		else
		 {
				DB::rollback();
				return redirect(route('purchase_debit_note_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
		 }
		}
		else
		{
			DB::rollback();
			return redirect(route('purchase_debit_note_list'))->with('alertMessage',"The current date is NOT within the financial year");

		} 
      }
	catch (\Exception $exception)
	 {
		  DB::rollback();
		  
		if ($exception->getCode() == 23000) {
			return redirect(route('purchase_debit_note_list'))->with('alertMessage',"Please Reload The Page And Try Again");

		}else{
			return redirect(route('purchase_debit_note_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

		}

     }
	catch (\Throwable $exception)
	 {
		  DB::rollback();
		  return redirect(route('purchase_debit_note_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
     }
   }  
 	
	public function get_material_alt_packing_size($id,$val)
      {
	 
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        $alt_uom = explode(",",$material->alt_uom);
	    $key = array_search($id, $alt_uom);
	    $alt_alt_packing_size = explode(",",$material->alt_packing_size);

		echo $alt_alt_packing_size[$key];
	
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
		  <option  value="">     </option>
		 <?php
		  foreach($material as $material_name)
			{
				?>
				  <option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>	
				<?php		
			}
			 
	   }
		
	public function purchase_debit_note_export($id)
	 {
		return Excel::download(new PurchaseDebitNoteExport($id),'purchase_debit_note.xlsx');
		 
	 }
	 
	public function purchase_debit_note_pdf($id)
	 {
		 $user_id=Session::get('user_id');
		 $get_data =DB::table('tbl_purchase_debit_note_header')				
			->leftJoin('tbl_supplier', 'tbl_purchase_debit_note_header.supplier_id', '=', 'tbl_supplier.id')
			->leftJoin('tbl_purchase_return_header as header', 'tbl_purchase_debit_note_header.purchase_order_id', '=', 'header.id')
			->leftJoin('tbl_customer', 'tbl_purchase_debit_note_header.distributor_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_purchase_debit_note_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_purchase_debit_note_header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_user', 'tbl_purchase_debit_note_header.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')		
			->leftJoin('tbl_company', 'tbl_purchase_debit_note_header.company_id', '=', 'tbl_company.id')
			->select('tbl_purchase_debit_note_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_supplier.address','tbl_supplier.email_id','tbl_supplier.contact_number','tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.address','tbl_customer.email','tbl_customer.contact_no','tbl_warehouse.warehouse_code', 'tbl_warehouse.warehouse_name',
			 'tbl_currency_type.currency_notation','tbl_user.first_name','tbl_city.city_name','tbl_company.company_name','tbl_company.address as com_address','tbl_company.company_logo','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no')->where('tbl_purchase_debit_note_header.id', '=',$id)->get()->first();
			 
		 $get_data_details =DB::table('tbl_purchase_debit_note_details')
               ->leftJoin('tbl_material_master', 'tbl_purchase_debit_note_details.material_id', '=', 'tbl_material_master.id')
			   ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_debit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
			   ->leftJoin('tbl_reason_type', 'tbl_purchase_debit_note_details.resion_id', '=', 'tbl_reason_type.id')
			   ->select('tbl_purchase_debit_note_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_purchase_debit_note_details.header_id', '=', $id)->get()->all();
		 
		 $pdf=PDF::loadView('export.pdf.purchase_debit_note_pdf',compact('get_data','get_data_details'));
		 
		  return $pdf->download('debit_note.pdf');
	  }
  }
